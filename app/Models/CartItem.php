<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class CartItem extends Model { protected $fillable = ['user_id','product_id','cart_id','product_variant_id','quantity'];
 protected function casts(): array { return ['quantity'=>'integer']; }
 public function user(): BelongsTo { return $this->belongsTo(User::class); }
 public function product(): BelongsTo { return $this->belongsTo(Product::class); } public function variant(): BelongsTo { return $this->belongsTo(ProductVariant::class,'product_variant_id'); } public function cart(): BelongsTo { return $this->belongsTo(Cart::class); } }
