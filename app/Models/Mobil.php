<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mobil extends Model
{
    protected $table = 'mobil';
    protected $primaryKey = 'no_polisi';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'no_polisi',
        'merk_mobil',
        'harga_sewa',
        'gambar',
        'bahan_bakar',
        'transmisi',
        'status',
    ];

    /**
     * Get all detail penyewaan for this mobil.
     */
    public function detailPenyewaan(): HasMany
    {
        return $this->hasMany(DetailPenyewaan::class, 'no_polisi', 'no_polisi');
    }

    /**
     * Scope to filter only available cars
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'tersedia');
    }

    /**
     * Check if car is available for rent
     */
    public function isAvailable(): bool
    {
        return $this->status === 'tersedia';
    }
}
