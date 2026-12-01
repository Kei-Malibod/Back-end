<?php
namespace App\Http\Controllers;
use App\Models\Wishlist;
use App\Http\Resources\WishlistResource;
use Illuminate\Http\Request;
class WishlistController extends Controller {
 public function index() { return WishlistResource::collection(Wishlist::query()->paginate(20)); }
 public function store(Request $request) { $data=$request->validate(['user_id'=>'required|exists:users,id','product_id'=>'required|exists:products,id']);  $record=Wishlist::create($data); return (new WishlistResource($record))->response()->setStatusCode(201); }
 public function show(Wishlist $wishlist) { return new WishlistResource($wishlist); }
 public function update(Request $request, Wishlist $wishlist) { $data=$request->validate(['user_id'=>'sometimes|exists:users,id','product_id'=>'sometimes|exists:products,id']); $wishlist->update($data); return new WishlistResource($wishlist->refresh()); }
 public function destroy(Wishlist $wishlist) { $wishlist->delete(); return response()->noContent(); }
}
