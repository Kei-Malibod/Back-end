<?php
namespace App\Http\Controllers;
use App\Models\Voucher;
use App\Http\Resources\VoucherResource;
use Illuminate\Http\Request;
class VoucherController extends Controller {
 public function index() { return VoucherResource::collection(Voucher::query()->paginate(20)); }
 public function store(Request $request) { $data=$request->validate(['code'=>'required|string|max:255|unique:vouchers,code','type'=>'required|in:fixed,percent','value'=>'required|numeric|min:0','minimum_spend'=>'sometimes|numeric|min:0','maximum_discount'=>'nullable|numeric|min:0','usage_limit'=>'nullable|integer|min:1','starts_at'=>'required|date','ends_at'=>'required|date|after:starts_at','is_active'=>'sometimes|boolean']);  $record=Voucher::create($data); return (new VoucherResource($record))->response()->setStatusCode(201); }
 public function show(Voucher $voucher) { return new VoucherResource($voucher); }
 public function update(Request $request, Voucher $voucher) { $data=$request->validate(['code'=>'sometimes|string|max:255|unique:vouchers,code,'. $voucher->id,'type'=>'sometimes|in:fixed,percent','value'=>'sometimes|numeric|min:0','minimum_spend'=>'sometimes|numeric|min:0','maximum_discount'=>'nullable|numeric|min:0','usage_limit'=>'nullable|integer|min:1','starts_at'=>'sometimes|date','ends_at'=>'sometimes|date|after:starts_at','is_active'=>'sometimes|boolean']); $voucher->update($data); return new VoucherResource($voucher->refresh()); }
 public function destroy(Voucher $voucher) { $voucher->delete(); return response()->noContent(); }
}
