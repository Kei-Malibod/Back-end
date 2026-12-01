<?php namespace App\Models; use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\{User,Product,Shop,Order,ShopOrder,OrderItem,ProductVariant,Inventory,CartItem}; class ProductVariant extends Model { protected $fillable=['product_id','sku','name','price','weight','is_active']; protected function casts():array{return ['price'=>'decimal:2','weight'=>'decimal:2','is_active'=>'boolean'];} public function product():BelongsTo{return $this->belongsTo(Product::class);} public function inventory():HasOne{return $this->hasOne(Inventory::class);} }
