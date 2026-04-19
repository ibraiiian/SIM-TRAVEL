<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Armada extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'jenis', 'plat_nomor', 'kapasitas', 'foto', 'status'];

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }

    public function kursis(): HasMany
    {
        return $this->hasMany(Kursi::class);
    }
}
