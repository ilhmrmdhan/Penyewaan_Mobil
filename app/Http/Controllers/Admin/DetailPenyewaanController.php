<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\DetailPenyewaan;
use App\Models\Sewa;
use App\Models\Mobil;
use Illuminate\Http\Request;

class DetailPenyewaanController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_kwitansi' => 'required|exists:sewa,no_kwitansi',
            'no_polisi' => 'required|exists:mobil,no_polisi',
            'waktu_sewa' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'jam_sewa' => 'required',
            'jam_kembali' => 'required',
        ]);

        // Get harga sewa from mobil
        $mobil = Mobil::where('no_polisi', $validated['no_polisi'])->first();
        $validated['jumlah'] = $mobil->harga_sewa * $validated['waktu_sewa'];

        DetailPenyewaan::create($validated);

        // Update sewa totals
        $this->updateSewaTotals($validated['no_kwitansi']);

        return redirect()->route('sewa.detail', $validated['no_kwitansi'])
            ->with('success', 'Detail penyewaan berhasil ditambahkan!');
    }

    public function edit(DetailPenyewaan $detailPenyewaan)
    {
        // Get cars currently being rented (exclude this detail's car)
        $mobilDipinjam = DetailPenyewaan::whereHas('sewa', function($q) use ($detailPenyewaan) {
            $q->whereIn('status', ['pending', 'menunggu_verifikasi', 'dikonfirmasi'])
              ->where('no_kwitansi', '!=', $detailPenyewaan->no_kwitansi);
        })->where('id', '!=', $detailPenyewaan->id) // exclude current detail
          ->pluck('no_polisi')->toArray();

        // Get available cars + current car
        $mobils = Mobil::where(function($q) use ($mobilDipinjam, $detailPenyewaan) {
            $q->whereNotIn('no_polisi', $mobilDipinjam)
              ->orWhere('no_polisi', $detailPenyewaan->no_polisi);
        })->orderBy('merk_mobil', 'asc')->get();
        
        return view('admin.sewa.detail-edit', compact('detailPenyewaan', 'mobils'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DetailPenyewaan $detailPenyewaan)
    {
        $validated = $request->validate([
            'no_polisi' => 'required|exists:mobil,no_polisi',
            'waktu_sewa' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'jam_sewa' => 'required',
            'jam_kembali' => 'required',
        ]);

        // Get harga sewa from mobil
        $mobil = Mobil::where('no_polisi', $validated['no_polisi'])->first();
        $validated['jumlah'] = $mobil->harga_sewa * $validated['waktu_sewa'];

        $no_kwitansi = $detailPenyewaan->no_kwitansi;
        $detailPenyewaan->update($validated);

        // Update sewa totals
        $this->updateSewaTotals($no_kwitansi);

        return redirect()->route('sewa.detail', $no_kwitansi)
            ->with('success', 'Detail penyewaan berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DetailPenyewaan $detailPenyewaan)
    {
        $no_kwitansi = $detailPenyewaan->no_kwitansi;
        $detailPenyewaan->delete();

        // Update sewa totals
        $this->updateSewaTotals($no_kwitansi);

        return redirect()->route('sewa.detail', $no_kwitansi)
            ->with('success', 'Detail penyewaan berhasil dihapus!');
    }

    /**
     * Update sewa totals after detail changes.
     */
    private function updateSewaTotals($no_kwitansi)
    {
        $sewa = Sewa::where('no_kwitansi', $no_kwitansi)->first();
        if ($sewa) {
            $total = $sewa->detailPenyewaan->sum('jumlah');
            $terbilang = ucwords(Sewa::terbilang($total)) . ' Rupiah';
            $sewa->update([
                'uang_sejumlah' => $total,
                'terbilang' => $terbilang,
            ]);
        }
    }
}
