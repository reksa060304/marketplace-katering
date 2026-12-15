<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use SoftDeletes;

    // merchant_id diisi lewat $merchant->menus()->create()
    protected $fillable = ['name', 'food_type', 'description', 'photo', 'price'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // Local scope: dipanggil sebagai Menu::filter($filters)
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        // % dan _ dari user di-escape agar dianggap huruf biasa
        $like = fn (string $value) => '%'.addcslashes($value, '%_\\').'%';

        return $query
            ->when($filters['location'] ?? null, fn (Builder $q, string $value) =>
                $q->whereHas('merchant', fn (Builder $m) => $m->where('address', 'ilike', $like($value))))
            ->when($filters['food_type'] ?? null, fn (Builder $q, string $value) =>
                $q->where('food_type', $value))
            ->when($filters['keyword'] ?? null, fn (Builder $q, string $value) =>
                // Dikelompokkan dalam where() agar OR tidak merusak filter lain
                $q->where(fn (Builder $w) => $w
                    ->where('name', 'ilike', $like($value))
                    ->orWhereHas('merchant', fn (Builder $m) => $m->where('company_name', 'ilike', $like($value)))));
    }
}
