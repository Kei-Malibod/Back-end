<?php namespace App\Models; use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\{User,Product,Shop,Order,ShopOrder,OrderItem,ProductVariant,Inventory,CartItem}; class Inventory extends Model { protected $fillable=['product_variant_id','quantity','reserved_quantity','low_stock_threshold']; public function variant():BelongsTo{return $this->belongsTo(ProductVariant::class,'product_variant_id');} }
