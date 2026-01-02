<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sewa extends Model
{
    protected $table = 'sewa';
    protected $primaryKey = 'no_kwitansi';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'no_kwitansi',
        'user_id',
        'tanggal_transaksi',
        'keterangan',
        'status',
        'bukti_pembayaran',
        'tanggal_bayar',
        'uang_sejumlah',
        'terbilang',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'date',
        'tanggal_bayar' => 'datetime',
    ];

    /**
     * Get the user (customer) that owns the sewa.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get all detail penyewaan for this sewa.
     */
    public function detailPenyewaan(): HasMany
    {
        return $this->hasMany(DetailPenyewaan::class, 'no_kwitansi', 'no_kwitansi');
    }

    /**
     * Calculate total from detail penyewaan.
     */
    public function hitungTotal(): int
    {
        return $this->detailPenyewaan->sum('jumlah');
    }

    /**
     * Get total attribute.
     */
    public function getTotalAttribute(): int
    {
        return $this->hitungTotal();
    }

    /**
     * Get terbilang text attribute.
     */
    public function getTerbilangTextAttribute(): string
    {
        $total = $this->hitungTotal();
        return ucwords(trim(self::terbilang($total))) . ' Rupiah';
    }

    /**
     * Get status badge class.
     */
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending' => 'badge-warning',
            'menunggu_verifikasi' => 'badge-primary',
            'dikonfirmasi' => 'badge-info',
            'selesai' => 'badge-success',
            'dibatalkan' => 'badge-danger',
            default => 'badge-secondary',
        };
    }

    /**
     * Get status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Menunggu Pembayaran',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'dikonfirmasi' => 'Dikonfirmasi',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => 'Unknown',
        };
    }

    /**
     * Convert number to Indonesian words (terbilang).
     */
    public static function terbilang($angka): string
    {
        $angka = abs($angka);
        $bilangan = ["", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas"];

        if ($angka < 12) {
            return $bilangan[$angka];
        } elseif ($angka < 20) {
            return self::terbilang($angka - 10) . " belas";
        } elseif ($angka < 100) {
            return self::terbilang(floor($angka / 10)) . " puluh " . self::terbilang($angka % 10);
        } elseif ($angka < 200) {
            return "seratus " . self::terbilang($angka - 100);
        } elseif ($angka < 1000) {
            return self::terbilang(floor($angka / 100)) . " ratus " . self::terbilang($angka % 100);
        } elseif ($angka < 2000) {
            return "seribu " . self::terbilang($angka - 1000);
        } elseif ($angka < 1000000) {
            return self::terbilang(floor($angka / 1000)) . " ribu " . self::terbilang($angka % 1000);
        } elseif ($angka < 1000000000) {
            return self::terbilang(floor($angka / 1000000)) . " juta " . self::terbilang($angka % 1000000);
        } else {
            return "Angka terlalu besar";
        }
    }
}
