<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class ShopVoucher extends Model { protected $table='shop_vouchers'; protected $fillable=['shop_id','code','type','value','minimum_spend','maximum_discount','usage_limit','used_count','starts_at','ends_at','is_active']; public function shop(): BelongsTo { return $this->belongsTo(Shop::class); } }
