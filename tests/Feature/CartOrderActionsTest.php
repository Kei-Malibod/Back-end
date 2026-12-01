<?php
namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartOrderActionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_reduce_or_clear_only_their_own_cart_item(): void
    {
        $buyer=User::factory()->create(['role'=>'buyer']);
        $other=User::factory()->create(['role'=>'buyer']);
        $shop=Shop::create(['owner_id'=>$buyer->id,'name'=>'Demo','slug'=>'demo']);
        $category=Category::create(['name'=>'Demo']);
        $product=Product::create(['shop_id'=>$shop->id,'category_id'=>$category->id,'name'=>'Mouse','slug'=>'mouse','price'=>100,'stock'=>10]);
        $variant=ProductVariant::create(['product_id'=>$product->id,'sku'=>'MOUSE-1','name'=>'Default','price'=>100]);
        Inventory::create(['product_variant_id'=>$variant->id,'quantity'=>10]);
        $cart=Cart::create(['user_id'=>$buyer->id,'status'=>'active']);
        $item=CartItem::create(['cart_id'=>$cart->id,'user_id'=>$buyer->id,'product_id'=>$product->id,'product_variant_id'=>$variant->id,'quantity'=>4]);
        $this->withToken($other->createToken('test')->plainTextToken)->deleteJson('/api/cart-items/'.$item->id)->assertForbidden();
        app('auth')->forgetGuards();
        $this->withToken($buyer->createToken('test')->plainTextToken)->patchJson('/api/cart-items/'.$item->id,['quantity'=>2])->assertOk()->assertJsonPath('data.quantity',2);
        $this->patchJson('/api/cart-items/'.$item->id,['quantity'=>0])->assertNoContent();
        $this->assertDatabaseMissing('cart_items',['id'=>$item->id]);
    }

    public function test_cancelling_pending_order_restores_inventory(): void
    {
        $buyer=User::factory()->create(['role'=>'buyer']);
        $shop=Shop::create(['owner_id'=>$buyer->id,'name'=>'Store','slug'=>'store']);
        $category=Category::create(['name'=>'Electronics']);
        $product=Product::create(['shop_id'=>$shop->id,'category_id'=>$category->id,'name'=>'Keyboard','slug'=>'keyboard','price'=>100,'stock'=>2,'sold_count'=>2]);
        $variant=ProductVariant::create(['product_id'=>$product->id,'sku'=>'KEY-1','name'=>'Default','price'=>100]);
        Inventory::create(['product_variant_id'=>$variant->id,'quantity'=>3]);
        $order=Order::create(['user_id'=>$buyer->id,'order_number'=>'ORD-STOCK','subtotal'=>200,'grand_total'=>200,'status'=>'pending']);
        $shopOrder=$order->shopOrders()->create(['shop_id'=>$shop->id,'subtotal'=>200,'total'=>200,'status'=>'pending']);
        $shopOrder->items()->create(['order_id'=>$order->id,'product_id'=>$product->id,'product_variant_id'=>$variant->id,'product_name'=>'Keyboard','sku'=>'KEY-1','unit_price'=>100,'quantity'=>2,'line_total'=>200,'status'=>'pending']);
        $this->withToken($buyer->createToken('test')->plainTextToken)->patchJson('/api/orders/'.$order->id,['status'=>'cancelled'])->assertOk();
        $this->assertSame(5,$variant->inventory->fresh()->quantity);
        $this->assertSame(0,$product->fresh()->sold_count);
        $this->assertSame('cancelled',$shopOrder->fresh()->status);
        $this->patchJson('/api/orders/'.$order->id,['status'=>'cancelled'])->assertUnprocessable();
        $this->assertSame(5,$variant->inventory->fresh()->quantity);
    }

    public function test_customer_can_cancel_only_their_pending_order(): void
    {
        $buyer=User::factory()->create(['role'=>'buyer']);
        $other=User::factory()->create(['role'=>'buyer']);
        $order=Order::create(['user_id'=>$buyer->id,'order_number'=>'ORD-TEST','subtotal'=>100,'grand_total'=>100,'status'=>'pending']);
        $this->withToken($other->createToken('test')->plainTextToken)->patchJson('/api/orders/'.$order->id,['status'=>'cancelled'])->assertForbidden();
        app('auth')->forgetGuards();
        $this->withToken($buyer->createToken('test')->plainTextToken)->patchJson('/api/orders/'.$order->id,['status'=>'cancelled'])->assertOk()->assertJsonPath('data.status','cancelled');
        $this->patchJson('/api/orders/'.$order->id,['status'=>'cancelled'])->assertUnprocessable();
    }
}
