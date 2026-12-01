<?php namespace App\Models; use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\{User,Product,Shop,Order,ShopOrder,OrderItem,ProductVariant,Inventory,CartItem}; class Review extends Model { protected $fillable=['user_id','product_id','order_item_id','rating','comment','image_url','is_visible']; public function user():BelongsTo{return $this->belongsTo(User::class);} public function product():BelongsTo{return $this->belongsTo(Product::class);} public function orderItem():BelongsTo{return $this->belongsTo(OrderItem::class);} }
