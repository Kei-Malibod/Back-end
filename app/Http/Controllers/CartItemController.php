<?php
namespace App\Http\Controllers;

use App\Http\Resources\CartItemResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartItemController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['user_id'=>'required|exists:users,id']);
        return CartItemResource::collection(CartItem::where('user_id',$request->user_id)->with('product')->paginate(20));
    }

    public function store(Request $request)
    {
        $data=$request->validate(['product_variant_id'=>'required|exists:product_variants,id','quantity'=>'required|integer|min:1']); $data['user_id']=$request->user()->id;
        $variant=ProductVariant::with('product')->findOrFail($data['product_variant_id']);
        if (!$variant->is_active || !$variant->product || !$variant->product->shop_id || $variant->product->status!=='active' || !$variant->inventory || $variant->inventory->quantity-$variant->inventory->reserved_quantity<$data['quantity']) throw ValidationException::withMessages(['quantity'=>'Variant unavailable or insufficient stock.']);
        $cart=Cart::firstOrCreate(['user_id'=>$data['user_id'],'status'=>'active']);
        $item=CartItem::where('cart_id',$cart->id)->where('product_variant_id',$variant->id)->first();
        if ($item) {
            $quantity=$item->quantity+$data['quantity'];
            if ($variant->inventory->quantity-$variant->inventory->reserved_quantity<$quantity) throw ValidationException::withMessages(['quantity'=>'Insufficient stock.']);
            $item->update(['quantity'=>$quantity]);
        } else $item=CartItem::create(['cart_id'=>$cart->id,'user_id'=>$data['user_id'],'product_id'=>$variant->product_id,'product_variant_id'=>$variant->id,'quantity'=>$data['quantity']]);
        return (new CartItemResource($item->load('product')))->response()->setStatusCode(201);
    }

    public function show(Request $request, CartItem $cartItem) { abort_unless($cartItem->user_id === $request->user()->id, 403); return new CartItemResource($cartItem->load('product')); }
    public function update(Request $request,CartItem $cartItem)
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);
        $data=$request->validate(['quantity'=>'required|integer|min:0']);
        if ($data['quantity'] === 0) { $cartItem->delete(); return response()->noContent(); }
        $variant=$cartItem->variant;
        if (!$variant || !$variant->inventory || $variant->inventory->quantity-$variant->inventory->reserved_quantity<$data['quantity']) throw ValidationException::withMessages(['quantity'=>'Insufficient stock.']);
        $cartItem->update($data);
        return new CartItemResource($cartItem->refresh()->load('product'));
    }
    public function destroy(Request $request, CartItem $cartItem) { abort_unless($cartItem->user_id === $request->user()->id, 403); $cartItem->delete(); return response()->noContent(); }
}
