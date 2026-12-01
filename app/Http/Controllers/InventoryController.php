<?php
namespace App\Http\Controllers;
use App\Models\Inventory;
use App\Http\Resources\InventoryResource;
use Illuminate\Http\Request;
class InventoryController extends Controller {
 public function index() { return InventoryResource::collection(Inventory::query()->paginate(20)); }
 public function store(Request $request) { $data=$request->validate(['product_variant_id'=>'required|exists:product_variants,id|unique:inventories,product_variant_id','quantity'=>'required|integer|min:0','reserved_quantity'=>'sometimes|integer|min:0','low_stock_threshold'=>'sometimes|integer|min:0']);  $record=Inventory::create($data); return (new InventoryResource($record))->response()->setStatusCode(201); }
 public function show(Inventory $inventory) { return new InventoryResource($inventory); }
 public function update(Request $request, Inventory $inventory) { $data=$request->validate(['product_variant_id'=>'sometimes|exists:product_variants,id|unique:inventories,product_variant_id,'. $inventory->id,'quantity'=>'sometimes|integer|min:0','reserved_quantity'=>'sometimes|integer|min:0','low_stock_threshold'=>'sometimes|integer|min:0']); $inventory->update($data); return new InventoryResource($inventory->refresh()); }
 public function destroy(Inventory $inventory) { $inventory->delete(); return response()->noContent(); }
}
