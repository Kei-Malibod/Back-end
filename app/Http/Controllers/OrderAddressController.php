<?php
namespace App\Http\Controllers;

use App\Http\Resources\OrderAddressResource;
use App\Models\OrderAddress;
use Illuminate\Http\Request;

class OrderAddressController extends Controller
{
    public function index() { return OrderAddressResource::collection(OrderAddress::paginate(20)); }
    public function store(Request $request) { $data=$request->validate(['order_id'=>'required|exists:orders,id|unique:order_addresses,order_id','recipient_name'=>'required|string|max:255','phone'=>'required|string|max:255','address_line'=>'required|string|max:255','barangay'=>'nullable|string|max:255','city'=>'required|string|max:255','province'=>'required|string|max:255','postal_code'=>'required|string|max:20']); return (new OrderAddressResource(OrderAddress::create($data)))->response()->setStatusCode(201); }
    public function show(OrderAddress $orderAddress) { return new OrderAddressResource($orderAddress); }
    public function update(Request $request, OrderAddress $orderAddress) { $orderAddress->update($request->validate(['recipient_name'=>'sometimes|string|max:255','phone'=>'sometimes|string|max:255','address_line'=>'sometimes|string|max:255','barangay'=>'nullable|string|max:255','city'=>'sometimes|string|max:255','province'=>'sometimes|string|max:255','postal_code'=>'sometimes|string|max:20'])); return new OrderAddressResource($orderAddress->refresh()); }
    public function destroy(OrderAddress $orderAddress) { $orderAddress->delete(); return response()->noContent(); }
}
