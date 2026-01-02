<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPenyewaan extends Model
{
    protected $table = 'detail_penyewaan';

    protected $fillable = [
        'no_kwitansi',
        'no_polisi',
        'waktu_sewa',
        'tanggal_pinjam',
        'tanggal_kembali',
        'jumlah',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
    ];

    /**
     * Get the sewa that owns this detail.
     */
    public function sewa(): BelongsTo
    {
        return $this->belongsTo(Sewa::class, 'no_kwitansi', 'no_kwitansi');
    }

    /**
     * Get the mobil for this detail.
     */
    public function mobil(): BelongsTo
    {
        return $this->belongsTo(Mobil::class, 'no_polisi', 'no_polisi');
    }
}
