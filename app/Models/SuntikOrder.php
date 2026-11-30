<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuntikOrder extends Model
{
    protected $fillable = [
        'user_id','platform','type','qty','price',
        'target','status','eta_minutes','progress',
        'started_at','finished_at','note',
    ];

    protected $casts = [
        'started_at'  => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Format harga rupiah
    public function getPriceFormattedAttribute(): string
    {
        return 'Rp' . number_format($this->price, 0, ',', '.');
    }

    // Label status Indonesia
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending_payment' => '⏳ Menunggu Bayar',
            'paid'            => '✅ Sudah Bayar',
            'processing'      => '⚙️ Diproses',
            'done'            => '🎉 Selesai',
            'failed'          => '❌ Gagal',
            default           => $this->status,
        };
    }
}
