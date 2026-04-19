<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    use HasFactory;

    protected $fillable = [
        'rute_id', 'armada_id', 'tanggal_berangkat', 
        'jam_berangkat', 'jam_tiba', 'harga', 
        'sisa_kursi', 'status', 'catatan'
    ];

    public function rute(): BelongsTo
    {
        return $this->belongsTo(Rute::class);
    }

    public function armada(): BelongsTo
    {
        return $this->belongsTo(Armada::class);
    }

    public function pemesanans(): HasMany
    {
        return $this->hasMany(Pemesanan::class);
    }
}
