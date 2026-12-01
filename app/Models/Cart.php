<?php namespace App\Models; use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\{User,Product,Shop,Order,ShopOrder,OrderItem,ProductVariant,Inventory,CartItem}; class Cart extends Model { protected $fillable=['user_id','status']; public function user():BelongsTo{return $this->belongsTo(User::class);} public function items():HasMany{return $this->hasMany(CartItem::class);} }
