<?php
namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use App\Models\Cart;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\Voucher;
use App\Models\ShopVoucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            
            'address_id' => 'required|exists:user_addresses,id',
            'payment_method' => 'required|in:cod,bank_transfer,ewallet,card',
            'voucher_code' => 'nullable|string',
            'shop_voucher_codes' => 'nullable|array',
            'shop_voucher_codes.*' => 'string',
        ]);

        $data['user_id'] = $request->user()->id;
        $order = DB::transaction(function () use ($data) {
            $address = \App\Models\Address::where('user_id', $data['user_id'])->findOrFail($data['address_id']);
            $cart = Cart::where('user_id', $data['user_id'])->where('status', 'active')->lockForUpdate()->firstOrFail();
            $items = $cart->items()->orderBy('id')->get();
            if ($items->isEmpty()) throw ValidationException::withMessages(['cart' => 'Cart is empty.']);

            $byShop = [];
            foreach ($items as $item) {
                if (!$item->product_variant_id) throw ValidationException::withMessages(['cart' => 'Each cart item needs a variant.']);
                $variant = ProductVariant::with('product')->findOrFail($item->product_variant_id);
                $inventory = $variant->inventory()->lockForUpdate()->first();
                if (!$variant->is_active || !$variant->product || $variant->product_id !== $item->product_id || !$variant->product->shop_id || $variant->product->status !== 'active' || !$inventory || $inventory->quantity - $inventory->reserved_quantity < $item->quantity) {
                    throw ValidationException::withMessages(['cart' => "Variant {$variant->sku} is unavailable or out of stock."]);
                }
                $byShop[$variant->product->shop_id][] = [$item, $variant, $inventory];
            }
            $subtotal = '0.00';
            $shopSubtotals = [];
            foreach ($byShop as $shopId => $rows) {
                $shopSubtotals[$shopId] = '0.00';
                foreach ($rows as [$item, $variant]) {
                    $shopSubtotals[$shopId] = bcadd($shopSubtotals[$shopId], bcmul($variant->price, (string) $item->quantity, 2), 2);
                }
                $subtotal = bcadd($subtotal, $shopSubtotals[$shopId], 2);
            }
            $platformDiscount = '0.00';
            $voucher = null;
            if (!empty($data['voucher_code'])) {
                $voucher = Voucher::where('code', $data['voucher_code'])->lockForUpdate()->first();
                $platformDiscount = $this->discount($voucher, $subtotal);
            }
            $order = Order::create([
                'user_id' => $data['user_id'], 'order_number' => 'ORD-'.Str::upper(Str::random(16)),
                'subtotal' => $subtotal, 'discount_total' => 0, 'shipping_fee' => 0,
                'grand_total' => 0, 'status' => 'pending', 'placed_at' => now(),
            ]);
            $order->address()->create($address->only(['recipient_name','phone','address_line','barangay','city','province','postal_code']));
            $shopDiscountTotal = '0.00';
            foreach ($byShop as $shopId => $rows) {
                $shopDiscount = '0.00';
                $shopVoucher = null;
                if (isset($data['shop_voucher_codes'][$shopId])) {
                    $shopVoucher = ShopVoucher::where('shop_id', $shopId)->where('code', $data['shop_voucher_codes'][$shopId])->lockForUpdate()->first();
                    $shopDiscount = $this->discount($shopVoucher, $shopSubtotals[$shopId]);
                }
                $shopDiscountTotal = bcadd($shopDiscountTotal, $shopDiscount, 2);
                $shopOrder = $order->shopOrders()->create([
                    'shop_id' => $shopId, 'subtotal' => $shopSubtotals[$shopId],
                    'discount_total' => $shopDiscount, 'shipping_fee' => 0,
                    'total' => bcsub($shopSubtotals[$shopId], $shopDiscount, 2), 'status' => 'pending',
                ]);
                foreach ($rows as [$item, $variant, $inventory]) {
                    $shopOrder->items()->create([
                        'order_id' => $order->id, 'product_id' => $variant->product_id,
                        'product_variant_id' => $variant->id, 'product_name' => $variant->product->name,
                        'sku' => $variant->sku, 'unit_price' => $variant->price,
                        'quantity' => $item->quantity, 'line_total' => bcmul($variant->price, (string) $item->quantity, 2),
                    ]);
                    $inventory->decrement('quantity', $item->quantity);
                    $variant->product->increment('sold_count', $item->quantity);
                }
                if ($shopVoucher) {
                    DB::table('shop_voucher_usages')->insert(['shop_voucher_id'=>$shopVoucher->id,'shop_order_id'=>$shopOrder->id,'user_id'=>$data['user_id'],'discount_amount'=>$shopDiscount,'used_at'=>now(),'created_at'=>now(),'updated_at'=>now()]);
                    $shopVoucher->increment('used_count');
                }
            }
            if ($voucher) {
                DB::table('voucher_usages')->insert(['voucher_id'=>$voucher->id,'user_id'=>$data['user_id'],'order_id'=>$order->id,'discount_amount'=>$platformDiscount,'used_at'=>now(),'created_at'=>now(),'updated_at'=>now()]);
                $voucher->increment('used_count');
            }
            $totalDiscount = bcadd($platformDiscount, $shopDiscountTotal, 2);
            $order->update(['discount_total'=>$totalDiscount,'grand_total'=>bcsub($subtotal,$totalDiscount,2)]);
            $order->payments()->create(['method'=>$data['payment_method'],'amount'=>$order->grand_total,'status'=>'pending']);
            $cart->items()->delete();
            return $order->load(['shopOrders.items','payments','address']);
        }, 3);

        return (new OrderResource($order))->response()->setStatusCode(201);
    }

    private function discount($voucher, string $subtotal): string
    {
        if (!$voucher || !$voucher->is_active || now()->lt($voucher->starts_at) || now()->gt($voucher->ends_at) || ($voucher->usage_limit !== null && $voucher->used_count >= $voucher->usage_limit) || bccomp($subtotal, (string)$voucher->minimum_spend, 2) < 0) {
            throw ValidationException::withMessages(['voucher_code' => 'Voucher is invalid or unavailable.']);
        }
        if (!in_array($voucher->type, ['fixed','percent'], true) || ($voucher->type === 'percent' && ($voucher->value < 0 || $voucher->value > 100))) throw ValidationException::withMessages(['voucher_code'=>'Voucher value is invalid.']);
        $amount = $voucher->type === 'percent' ? bcdiv(bcmul($subtotal, (string)$voucher->value, 2), '100', 2) : (string)$voucher->value;
        if ($voucher->maximum_discount !== null && bccomp($amount, (string)$voucher->maximum_discount, 2) > 0) $amount = (string)$voucher->maximum_discount;
        return bccomp($amount, $subtotal, 2) > 0 ? $subtotal : $amount;
    }
}
