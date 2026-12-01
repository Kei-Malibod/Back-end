<?php namespace App\Models; use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\{User,Product,Shop,Order,ShopOrder,OrderItem,ProductVariant,Inventory,CartItem}; class Payment extends Model { protected $fillable=['order_id','method','transaction_reference','amount','status','paid_at']; protected function casts():array{return ['amount'=>'decimal:2','paid_at'=>'datetime'];} public function order():BelongsTo{return $this->belongsTo(Order::class);} }
