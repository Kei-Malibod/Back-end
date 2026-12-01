<?php
namespace App\Http\Controllers;
use App\Models\ShopVoucher;
use App\Http\Resources\ShopVoucherResource;
use Illuminate\Http\Request;
class ShopVoucherController extends Controller {
 public function index() { return ShopVoucherResource::collection(ShopVoucher::query()->paginate(20)); }
 public function store(Request $request) { $data=$request->validate(['shop_id'=>'required|exists:shops,id','code'=>'required|string|max:255|unique:shop_vouchers,code','type'=>'required|in:fixed,percent','value'=>'required|numeric|min:0','minimum_spend'=>'sometimes|numeric|min:0','maximum_discount'=>'nullable|numeric|min:0','usage_limit'=>'nullable|integer|min:1','starts_at'=>'required|date','ends_at'=>'required|date|after:starts_at','is_active'=>'sometimes|boolean']);  $record=ShopVoucher::create($data); return (new ShopVoucherResource($record))->response()->setStatusCode(201); }
 public function show(ShopVoucher $shopVoucher) { return new ShopVoucherResource($shopVoucher); }
 public function update(Request $request, ShopVoucher $shopVoucher) { $data=$request->validate(['shop_id'=>'sometimes|exists:shops,id','code'=>'sometimes|string|max:255|unique:shop_vouchers,code,'. $shopVoucher->id,'type'=>'sometimes|in:fixed,percent','value'=>'sometimes|numeric|min:0','minimum_spend'=>'sometimes|numeric|min:0','maximum_discount'=>'nullable|numeric|min:0','usage_limit'=>'nullable|integer|min:1','starts_at'=>'sometimes|date','ends_at'=>'sometimes|date|after:starts_at','is_active'=>'sometimes|boolean']); $shopVoucher->update($data); return new ShopVoucherResource($shopVoucher->refresh()); }
 public function destroy(ShopVoucher $shopVoucher) { $shopVoucher->delete(); return response()->noContent(); }
}
