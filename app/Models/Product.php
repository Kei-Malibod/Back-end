<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Product extends Model { protected $fillable = ['shop_id','category_id','name','slug','description','price','stock','image','brand','status','rating','sold_count'];
 protected function casts(): array { return ['price'=>'decimal:2','stock'=>'integer']; }
 public function category(): BelongsTo { return $this->belongsTo(Category::class); }
 public function cartItems(): HasMany { return $this->hasMany(CartItem::class); } public function variants(): HasMany { return $this->hasMany(ProductVariant::class); } public function images(): HasMany { return $this->hasMany(ProductImage::class); } public function shop(): BelongsTo { return $this->belongsTo(Shop::class); } public function reviews(): HasMany { return $this->hasMany(Review::class); } public function wishlists(): HasMany { return $this->hasMany(Wishlist::class); } }
