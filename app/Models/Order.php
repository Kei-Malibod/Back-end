<?php namespace App\Models; use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\{User,Product,Shop,Order,ShopOrder,OrderItem,ProductVariant,Inventory,CartItem}; class Order extends Model { protected $fillable=['user_id','order_number','subtotal','discount_total','shipping_fee','grand_total','status','placed_at']; protected function casts():array{return ['subtotal'=>'decimal:2','discount_total'=>'decimal:2','shipping_fee'=>'decimal:2','grand_total'=>'decimal:2','placed_at'=>'datetime'];} public function user():BelongsTo{return $this->belongsTo(User::class);} public function shopOrders():HasMany{return $this->hasMany(ShopOrder::class);} public function payments():HasMany{return $this->hasMany(Payment::class);} public function address():HasOne{return $this->hasOne(OrderAddress::class);} }
