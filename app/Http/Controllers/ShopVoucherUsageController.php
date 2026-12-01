<?php
namespace App\Http\Controllers;

use App\Http\Resources\ShopVoucherUsageResource;
use App\Models\ShopVoucherUsage;
use Illuminate\Http\Request;

class ShopVoucherUsageController extends Controller
{
    public function index(Request $request) { return ShopVoucherUsageResource::collection(ShopVoucherUsage::when($request->user_id,fn($q,$id)=>$q->where('user_id',$id))->paginate(20)); }
    public function store(Request $request) { $data=$request->validate(['shop_voucher_id'=>'required|exists:shop_vouchers,id','shop_order_id'=>'required|exists:shop_orders,id','user_id'=>'required|exists:users,id','discount_amount'=>'required|numeric|min:0','used_at'=>'required|date']); return (new ShopVoucherUsageResource(ShopVoucherUsage::create($data)))->response()->setStatusCode(201); }
    public function show(ShopVoucherUsage $shopVoucherUsage) { return new ShopVoucherUsageResource($shopVoucherUsage); }
    public function update(Request $request, ShopVoucherUsage $shopVoucherUsage) { $shopVoucherUsage->update($request->validate(['discount_amount'=>'required|numeric|min:0','used_at'=>'required|date'])); return new ShopVoucherUsageResource($shopVoucherUsage->refresh()); }
    public function destroy(ShopVoucherUsage $shopVoucherUsage) { $shopVoucherUsage->delete(); return response()->noContent(); }
}
