<?php
namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function admin(Request $request)
    {
        abort_unless($request->user()->role === 'admin', 403);
        return response()->json([
            'users' => User::count(), 'products' => Product::count(), 'orders' => Order::count(),
            'sales' => (float) Order::whereIn('status', ['paid','processing','shipped','delivered'])->sum('grand_total'),
            'average_rating' => round((float) Review::avg('rating'), 2),
            'recent_users' => User::latest()->limit(8)->get(['id','name','email','role','created_at']),
            'recent_products' => Product::with('shop')->latest()->limit(8)->get(),
            'recent_orders' => Order::with('user')->latest()->limit(20)->get(),
        ]);
    }

    public function seller(Request $request)
    {
        abort_unless(in_array($request->user()->role, ['seller','admin'], true), 403);
        $shopIds = $request->user()->shops()->pluck('id');
        $products = Product::whereIn('shop_id', $shopIds)->with('reviews')->withAvg('reviews', 'rating')->latest()->get();
        return response()->json([
            'shops' => Shop::whereIn('id', $shopIds)->get(), 'products' => $products,
            'orders' => DB::table('shop_orders')->whereIn('shop_id', $shopIds)->count(),
            'sales' => (float) DB::table('shop_orders')->whereIn('shop_id', $shopIds)->whereIn('status',['paid','processing','shipped','delivered'])->sum('total'),
        ]);
    }

    public function customer(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'cart' => CartItem::where('user_id', $user->id)->with(['product','variant'])->get(),
            'addresses' => \App\Models\Address::where('user_id', $user->id)->latest()->get(),
            'orders' => Order::where('user_id', $user->id)->with('shopOrders.items')->latest()->limit(10)->get(),
            'reviews' => Review::where('user_id', $user->id)->with('product')->latest()->get(),
        ]);
    }
}
