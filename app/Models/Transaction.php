<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    /**
     * Daftar fasilitas tambahan terpusat untuk form kasir dan customer.
     */
    public const ADD_ONS = [
        'controller_ps5' => ['label' => 'Extra Controller PS5', 'price' => 10000],
        'snack' => ['label' => 'Paket Snack & Minum', 'price' => 15000],
        'nintendo' => ['label' => 'Konsol Nintendo Switch', 'price' => 20000],
        'vr_gear' => ['label' => 'VR Gear', 'price' => 25000],
    ];

    protected $fillable = [
        'user_id',
        'hub_id',
        'customer_name',
        'duration_hours',
        'add_on_name',
        'add_on_price',
        'total_price',
        'start_time',
        'end_time',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
        ];
    }

    /**
     * Relasi ke ruangan (Hub).
     */
    public function hub()
    {
        return $this->belongsTo(Hub::class);
    }

    /**
     * Relasi ke akun customer (opsional untuk walk-in kasir).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Label add-on yang ramah pengguna untuk tampilan UI.
     */
    public function addOnLabel(): ?string
    {
        if (! $this->add_on_name) {
            return null;
        }

        return self::ADD_ONS[$this->add_on_name]['label'] ?? $this->add_on_name;
    }
}