<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Voucher extends Model { protected $table='vouchers'; protected $fillable=['code','type','value','minimum_spend','maximum_discount','usage_limit','used_count','starts_at','ends_at','is_active'];  }
