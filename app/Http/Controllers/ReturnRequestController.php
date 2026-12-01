<?php
namespace App\Http\Controllers;
use App\Models\ReturnRequest;
use App\Http\Resources\ReturnRequestResource;
use Illuminate\Http\Request;
class ReturnRequestController extends Controller {
 public function index() { return ReturnRequestResource::collection(ReturnRequest::query()->paginate(20)); }
 public function store(Request $request) { $data=$request->validate(['shop_order_id'=>'required|exists:shop_orders,id','order_item_id'=>'required|exists:order_items,id','user_id'=>'required|exists:users,id','reason'=>'required|string|max:255','description'=>'nullable|string','quantity'=>'required|integer|min:1','refund_amount'=>'sometimes|numeric|min:0']); $data['requested_at']=now(); $record=ReturnRequest::create($data); return (new ReturnRequestResource($record))->response()->setStatusCode(201); }
 public function show(ReturnRequest $returnRequest) { return new ReturnRequestResource($returnRequest); }
 public function update(Request $request, ReturnRequest $returnRequest) { $data=$request->validate(['shop_order_id'=>'sometimes|exists:shop_orders,id','order_item_id'=>'sometimes|exists:order_items,id','user_id'=>'sometimes|exists:users,id','reason'=>'sometimes|string|max:255','description'=>'nullable|string','quantity'=>'sometimes|integer|min:1','refund_amount'=>'sometimes|numeric|min:0']); $returnRequest->update($data); return new ReturnRequestResource($returnRequest->refresh()); }
 public function destroy(ReturnRequest $returnRequest) { $returnRequest->delete(); return response()->noContent(); }
}
