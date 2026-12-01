<?php
namespace App\Http\Controllers;
use App\Models\ProductImage;
use App\Http\Resources\ProductImageResource;
use Illuminate\Http\Request;
class ProductImageController extends Controller {
 public function index() { return ProductImageResource::collection(ProductImage::query()->paginate(20)); }
 public function store(Request $request) { $data=$request->validate(['product_id'=>'required|exists:products,id','image_url'=>'required|string|max:255','is_primary'=>'sometimes|boolean','sort_order'=>'sometimes|integer|min:0']);  $record=ProductImage::create($data); return (new ProductImageResource($record))->response()->setStatusCode(201); }
 public function show(ProductImage $productImage) { return new ProductImageResource($productImage); }
 public function update(Request $request, ProductImage $productImage) { $data=$request->validate(['product_id'=>'sometimes|exists:products,id','image_url'=>'sometimes|string|max:255','is_primary'=>'sometimes|boolean','sort_order'=>'sometimes|integer|min:0']); $productImage->update($data); return new ProductImageResource($productImage->refresh()); }
 public function destroy(ProductImage $productImage) { $productImage->delete(); return response()->noContent(); }
}
