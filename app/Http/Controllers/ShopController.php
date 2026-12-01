<?php
namespace App\Http\Controllers;
use App\Models\Shop;
use App\Http\Resources\ShopResource;
use Illuminate\Http\Request;
class ShopController extends Controller {
 public function index() { return ShopResource::collection(Shop::query()->paginate(20)); }
 public function store(Request $request) { $data=$request->validate(['owner_id'=>'required|exists:users,id','name'=>'required|string|max:255','slug'=>'required|string|max:255|unique:shops,slug','description'=>'nullable|string','logo'=>'nullable|string','status'=>'sometimes|in:active,inactive']);  $record=Shop::create($data); return (new ShopResource($record))->response()->setStatusCode(201); }
 public function show(Shop $shop) { return new ShopResource($shop); }
 public function update(Request $request, Shop $shop) { $data=$request->validate(['owner_id'=>'sometimes|exists:users,id','name'=>'sometimes|string|max:255','slug'=>'sometimes|string|max:255|unique:shops,slug,'. $shop->id,'description'=>'nullable|string','logo'=>'nullable|string','status'=>'sometimes|in:active,inactive']); $shop->update($data); return new ShopResource($shop->refresh()); }
 public function destroy(Shop $shop) { $shop->delete(); return response()->noContent(); }
}
