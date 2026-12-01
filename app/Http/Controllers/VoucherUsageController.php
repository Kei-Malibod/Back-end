<?php
namespace App\Http\Controllers;

use App\Http\Resources\VoucherUsageResource;
use App\Models\VoucherUsage;
use Illuminate\Http\Request;

class VoucherUsageController extends Controller
{
    public function index(Request $request) { return VoucherUsageResource::collection(VoucherUsage::when($request->user_id,fn($q,$id)=>$q->where('user_id',$id))->paginate(20)); }
    public function store(Request $request) { $data=$request->validate(['voucher_id'=>'required|exists:vouchers,id','user_id'=>'required|exists:users,id','order_id'=>'required|exists:orders,id','discount_amount'=>'required|numeric|min:0','used_at'=>'required|date']); return (new VoucherUsageResource(VoucherUsage::create($data)))->response()->setStatusCode(201); }
    public function show(VoucherUsage $voucherUsage) { return new VoucherUsageResource($voucherUsage); }
    public function update(Request $request, VoucherUsage $voucherUsage) { $voucherUsage->update($request->validate(['discount_amount'=>'required|numeric|min:0','used_at'=>'required|date'])); return new VoucherUsageResource($voucherUsage->refresh()); }
    public function destroy(VoucherUsage $voucherUsage) { $voucherUsage->delete(); return response()->noContent(); }
}
