<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class ReturnRequest extends Model { protected $table='returns'; protected $fillable=['shop_order_id','order_item_id','user_id','reason','description','quantity','status','refund_amount','requested_at','resolved_at']; public function shopOrder(): BelongsTo { return $this->belongsTo(ShopOrder::class); }
public function orderItem(): BelongsTo { return $this->belongsTo(OrderItem::class); }
public function user(): BelongsTo { return $this->belongsTo(User::class); } }
