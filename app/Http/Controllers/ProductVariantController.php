<?php
namespace App\Http\Controllers;
use App\Models\ProductVariant;
use App\Http\Resources\ProductVariantResource;
use Illuminate\Http\Request;
class ProductVariantController extends Controller {
 public function index() { return ProductVariantResource::collection(ProductVariant::query()->paginate(20)); }
 public function store(Request $request) { $data=$request->validate(['product_id'=>'required|exists:products,id','sku'=>'required|string|max:255|unique:product_variants,sku','name'=>'required|string|max:255','price'=>'required|numeric|min:0','weight'=>'nullable|numeric|min:0','is_active'=>'sometimes|boolean']);  $record=ProductVariant::create($data); return (new ProductVariantResource($record))->response()->setStatusCode(201); }
 public function show(ProductVariant $productVariant) { return new ProductVariantResource($productVariant); }
 public function update(Request $request, ProductVariant $productVariant) { $data=$request->validate(['product_id'=>'sometimes|exists:products,id','sku'=>'sometimes|string|max:255|unique:product_variants,sku,'. $productVariant->id,'name'=>'sometimes|string|max:255','price'=>'sometimes|numeric|min:0','weight'=>'nullable|numeric|min:0','is_active'=>'sometimes|boolean']); $productVariant->update($data); return new ProductVariantResource($productVariant->refresh()); }
 public function destroy(ProductVariant $productVariant) { $productVariant->delete(); return response()->noContent(); }
}
