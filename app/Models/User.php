<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    public function cartItems(): HasMany { return $this->hasMany(CartItem::class); } public function shops(): HasMany { return $this->hasMany(Shop::class,'owner_id'); } public function addresses(): HasMany { return $this->hasMany(Address::class); } public function orders(): HasMany { return $this->hasMany(Order::class); } public function carts(): HasMany { return $this->hasMany(Cart::class); } public function reviews(): HasMany { return $this->hasMany(Review::class); } public function wishlists(): HasMany { return $this->hasMany(Wishlist::class); } public function shopFollows(): HasMany { return $this->hasMany(ShopFollower::class); }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone', 'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
