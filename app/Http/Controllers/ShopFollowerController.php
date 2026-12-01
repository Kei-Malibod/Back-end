<?php
namespace App\Http\Controllers;
use App\Models\ShopFollower;
use App\Http\Resources\ShopFollowerResource;
use Illuminate\Http\Request;
class ShopFollowerController extends Controller {
 public function index() { return ShopFollowerResource::collection(ShopFollower::query()->paginate(20)); }
 public function store(Request $request) { $data=$request->validate(['shop_id'=>'required|exists:shops,id','user_id'=>'required|exists:users,id']);  $record=ShopFollower::create($data); return (new ShopFollowerResource($record))->response()->setStatusCode(201); }
 public function show(ShopFollower $shopFollower) { return new ShopFollowerResource($shopFollower); }
 public function update(Request $request, ShopFollower $shopFollower) { $data=$request->validate(['shop_id'=>'sometimes|exists:shops,id','user_id'=>'sometimes|exists:users,id']); $shopFollower->update($data); return new ShopFollowerResource($shopFollower->refresh()); }
 public function destroy(ShopFollower $shopFollower) { $shopFollower->delete(); return response()->noContent(); }
}
