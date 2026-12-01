<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class ShopVoucherUsage extends Model { protected $table='shop_voucher_usages'; protected $fillable=['shop_voucher_id','shop_order_id','user_id','discount_amount','used_at']; public function shopVoucher(): BelongsTo { return $this->belongsTo(ShopVoucher::class); }
public function shopOrder(): BelongsTo { return $this->belongsTo(ShopOrder::class); }
public function user(): BelongsTo { return $this->belongsTo(User::class); } }
