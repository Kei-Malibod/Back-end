<?php namespace App\Models; use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\{User,Product,Shop,Order,ShopOrder,OrderItem,ProductVariant,Inventory,CartItem}; class Shop extends Model { protected $fillable=['owner_id','name','slug','description','logo','status','rating']; protected function casts(): array{return ['rating'=>'decimal:2'];} public function owner(): BelongsTo{return $this->belongsTo(User::class,'owner_id');} public function products(): HasMany{return $this->hasMany(Product::class);} public function shopOrders(): HasMany{return $this->hasMany(ShopOrder::class);} public function vouchers(): HasMany{return $this->hasMany(ShopVoucher::class);} public function followers(): HasMany{return $this->hasMany(ShopFollower::class);} }
