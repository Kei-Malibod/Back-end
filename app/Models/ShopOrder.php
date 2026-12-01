<?php namespace App\Models; use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\{User,Product,Shop,Order,ShopOrder,OrderItem,ProductVariant,Inventory,CartItem}; class ShopOrder extends Model { protected $fillable=['order_id','shop_id','subtotal','discount_total','shipping_fee','total','status']; protected function casts():array{return ['subtotal'=>'decimal:2','discount_total'=>'decimal:2','shipping_fee'=>'decimal:2','total'=>'decimal:2'];} public function order():BelongsTo{return $this->belongsTo(Order::class);} public function shop():BelongsTo{return $this->belongsTo(Shop::class);} public function items():HasMany{return $this->hasMany(OrderItem::class);} public function shipments():HasMany{return $this->hasMany(Shipment::class);} public function returns():HasMany{return $this->hasMany(ReturnRequest::class);} }
