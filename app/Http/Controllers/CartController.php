<?php
namespace App\Http\Controllers;

use App\Http\Resources\CartResource;
use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request) { return CartResource::collection(Cart::with('items.product','items.variant')->where('user_id',$request->user()->id)->paginate(20)); }
    public function store(Request $request) { $data=$request->validate(['status'=>'sometimes|in:active,checked_out,abandoned']); $data['user_id']=$request->user()->id; $cart=Cart::create($data); return (new CartResource($cart->load('items')))->response()->setStatusCode(201); }
    public function show(Request $request, Cart $cart) { abort_unless($cart->user_id === $request->user()->id, 403); return new CartResource($cart->load('items.product','items.variant')); }
    public function update(Request $request, Cart $cart) { abort_unless($cart->user_id === $request->user()->id, 403); $cart->update($request->validate(['status'=>'required|in:active,checked_out,abandoned'])); return new CartResource($cart->refresh()->load('items')); }
    public function destroy(Request $request, Cart $cart) { abort_unless($cart->user_id === $request->user()->id, 403); $cart->delete(); return response()->noContent(); }
}
