<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class OrderAddress extends Model { protected $table='order_addresses'; protected $fillable=['order_id','recipient_name','phone','address_line','barangay','city','province','postal_code']; public function order(): BelongsTo { return $this->belongsTo(Order::class); } }
