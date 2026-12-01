<?php
namespace App\Http\Controllers;

use App\Http\Resources\ShopOrderResource;
use App\Models\ShopOrder;
use Illuminate\Http\Request;

class ShopOrderController extends Controller
{
    public function index(Request $request) { return ShopOrderResource::collection(ShopOrder::with('items','shop')->when($request->shop_id,fn($q,$id)=>$q->where('shop_id',$id))->paginate(20)); }
    public function store(Request $request) { $data=$request->validate(['order_id'=>'required|exists:orders,id','shop_id'=>'required|exists:shops,id','subtotal'=>'required|numeric|min:0','discount_total'=>'sometimes|numeric|min:0','shipping_fee'=>'sometimes|numeric|min:0','total'=>'required|numeric|min:0','status'=>'sometimes|string']); return (new ShopOrderResource(ShopOrder::create($data)))->response()->setStatusCode(201); }
    public function show(ShopOrder $shopOrder) { return new ShopOrderResource($shopOrder->load('items','shop','shipments')); }
    public function update(Request $request, ShopOrder $shopOrder) { $shopOrder->update($request->validate(['status'=>'required|in:pending,processing,shipped,delivered,cancelled,returned'])); return new ShopOrderResource($shopOrder->refresh()); }
    public function destroy(ShopOrder $shopOrder) { $shopOrder->delete(); return response()->noContent(); }
}
