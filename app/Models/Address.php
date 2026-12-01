<?php namespace App\Models; use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\{User,Product,Shop,Order,ShopOrder,OrderItem,ProductVariant,Inventory,CartItem}; class Address extends Model { protected $table='user_addresses'; protected $fillable=['user_id','recipient_name','phone','address_line','barangay','city','province','postal_code','label','is_default']; public function user(): BelongsTo{return $this->belongsTo(User::class);} }
