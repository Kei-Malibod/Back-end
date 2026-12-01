<?php
namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request) {
        $query = Order::with(['shopOrders.items','payments','address'])->latest();
        if ($request->user()->role !== 'admin') $query->where('user_id', $request->user()->id);
        return OrderResource::collection($query->paginate(20));
    }
    public function show(Request $request, Order $order) {
        abort_unless($order->user_id === $request->user()->id || $request->user()->role === 'admin', 403);
        return new OrderResource($order->load(['shopOrders.items','payments','address']));
    }
    public function update(Request $request, Order $order) {
        $admin = $request->user()->role === 'admin';
        abort_unless($admin || $request->user()->id === $order->user_id, 403);
        $data = $request->validate(['status' => ['required', Rule::in($admin ? ['pending','paid','processing','shipped','delivered','cancelled','refunded'] : ['cancelled'])]]);
        DB::transaction(function () use ($order, $data, $admin) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            if ($data['status'] === 'cancelled') {
                if ($locked->status !== 'pending') throw ValidationException::withMessages(['status' => 'Only pending orders can be cancelled.']);
                foreach ($locked->shopOrders()->with('items')->get() as $shopOrder) {
                    foreach ($shopOrder->items as $item) {
                        if ($item->product_variant_id) {
                            ProductVariant::find($item->product_variant_id)?->inventory()->increment('quantity', $item->quantity);
                        }
                        $item->product?->decrement('sold_count', $item->quantity);
                        $item->update(['status' => 'cancelled']);
                    }
                    $shopOrder->update(['status' => 'cancelled']);
                }
                $locked->payments()->where('status', 'pending')->update(['status' => 'failed']);
            }
            $locked->update($data);
        });
        return new OrderResource($order->refresh()->load(['shopOrders.items','payments','address']));
    }
    public function destroy(Request $request, Order $order) {
        abort_unless($request->user()->role === 'admin', 403);
        $order->delete(); return response()->noContent();
    }
}
