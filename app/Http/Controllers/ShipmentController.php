<?php
namespace App\Http\Controllers;
use App\Models\Shipment;
use App\Http\Resources\ShipmentResource;
use Illuminate\Http\Request;
class ShipmentController extends Controller {
 public function index() { return ShipmentResource::collection(Shipment::query()->paginate(20)); }
 public function store(Request $request) { $data=$request->validate(['shop_order_id'=>'required|exists:shop_orders,id','courier'=>'required|string|max:255','tracking_number'=>'nullable|string|max:255|unique:shipments,tracking_number','status'=>'sometimes|in:pending,shipped,delivered,failed','shipped_at'=>'nullable|date','delivered_at'=>'nullable|date']);  $record=Shipment::create($data); return (new ShipmentResource($record))->response()->setStatusCode(201); }
 public function show(Shipment $shipment) { return new ShipmentResource($shipment); }
 public function update(Request $request, Shipment $shipment) { $data=$request->validate(['shop_order_id'=>'sometimes|exists:shop_orders,id','courier'=>'sometimes|string|max:255','tracking_number'=>'nullable|string|max:255|unique:shipments,tracking_number,'. $shipment->id,'status'=>'sometimes|in:pending,shipped,delivered,failed','shipped_at'=>'nullable|date','delivered_at'=>'nullable|date']); $shipment->update($data); return new ShipmentResource($shipment->refresh()); }
 public function destroy(Shipment $shipment) { $shipment->delete(); return response()->noContent(); }
}
