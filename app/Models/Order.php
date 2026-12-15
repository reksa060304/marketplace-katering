<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    public const STATUS_PENDING = 'pending';

    // merchant_id, total_price, status WAJIB dihitung di server, bukan dari input form
    protected $fillable = [
        'merchant_id', 'menu_id', 'quantity', 'delivery_date', 'total_price', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'delivery_date' => 'date',
            'total_price' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    // withTrashed: riwayat order tetap menampilkan menu yang sudah dihapus
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class)->withTrashed();
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }
}
