<?php
namespace App\Http\Controllers;

use App\Http\Resources\OrderItemResource;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    public function index(Request $request) { return OrderItemResource::collection(OrderItem::with(['product','variant'])->when($request->order_id,fn($q,$id)=>$q->where('order_id',$id))->paginate(20)); }
    public function store(Request $request) { $data=$request->validate(['order_id'=>'required|exists:orders,id','shop_order_id'=>'required|exists:shop_orders,id','product_id'=>'required|exists:products,id','product_variant_id'=>'nullable|exists:product_variants,id','product_name'=>'required|string','sku'=>'nullable|string','unit_price'=>'required|numeric|min:0','quantity'=>'required|integer|min:1','line_total'=>'required|numeric|min:0','status'=>'sometimes|string']); return new OrderItemResource(OrderItem::create($data)); }
    public function show(OrderItem $orderItem) { return new OrderItemResource($orderItem->load(['product','variant'])); }
    public function update(Request $request, OrderItem $orderItem) { $orderItem->update($request->validate(['status'=>'required|string','quantity'=>'sometimes|integer|min:1'])); return new OrderItemResource($orderItem->refresh()); }
    public function destroy(OrderItem $orderItem) { $orderItem->delete(); return response()->noContent(); }
}
