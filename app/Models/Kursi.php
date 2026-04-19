<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kursi extends Model
{
    use HasFactory;

    protected $fillable = ['armada_id', 'nomor_kursi', 'tipe'];

    public function armada(): BelongsTo
    {
        return $this->belongsTo(Armada::class);
    }

    public function detailPemesanans(): HasMany
    {
        return $this->hasMany(DetailPemesanan::class);
    }
}
