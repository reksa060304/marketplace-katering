<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    public const ROLE_MERCHANT = 'merchant';
    public const ROLE_CUSTOMER = 'customer';

    protected $fillable = [
        'name', 'email', 'password', 'role', 'company_name', 'address', 'phone',
    ];

    // Tidak ikut tampil saat model diubah menjadi array / JSON
    protected $hidden = ['password', 'remember_token'];

    public function merchant(): HasOne
    {
        return $this->hasOne(Merchant::class);
    }

    // Nama FK bukan user_id, jadi harus disebutkan
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    public function isMerchant(): bool
    {
        return $this->role === self::ROLE_MERCHANT;
    }

    public function isCustomer(): bool
    {
        return $this->role === self::ROLE_CUSTOMER;
    }

    public function homeRoute(): string
    {
        return $this->isMerchant() ? 'merchant.orders.index' : 'customer.catalog';
    }
}
