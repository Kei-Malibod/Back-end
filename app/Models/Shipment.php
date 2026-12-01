<?php namespace App\Models; use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\{User,Product,Shop,Order,ShopOrder,OrderItem,ProductVariant,Inventory,CartItem}; class Shipment extends Model { protected $fillable=['shop_order_id','courier','tracking_number','status','shipped_at','delivered_at']; protected function casts():array{return ['shipped_at'=>'datetime','delivered_at'=>'datetime'];} public function shopOrder():BelongsTo{return $this->belongsTo(ShopOrder::class);} }
