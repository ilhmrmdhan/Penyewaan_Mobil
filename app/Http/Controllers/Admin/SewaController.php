<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Sewa;
use App\Models\User;
use App\Models\Mobil;
use App\Models\DetailPenyewaan;
use Illuminate\Http\Request;

class SewaController extends Controller
{
    /**
     * Display active orders (pending, dikonfirmasi).
     */
    public function index(Request $request)
    {
        $query = Sewa::with(['user', 'detailPenyewaan'])
            ->whereIn('status', ['pending', 'menunggu_verifikasi', 'dikonfirmasi']);

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('no_kwitansi', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', function($uq) use ($request) {
                      $uq->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Sorting
        if ($request->sort == 'oldest') {
            $query->orderBy('tanggal_transaksi', 'asc');
        } else {
            $query->orderBy('tanggal_transaksi', 'desc');
        }

        $sewas = $query->get();

        return view('admin.sewa.index', compact('sewas'));
    }

    /**
     * Display order history (selesai, dibatalkan).
     */
    public function riwayat(Request $request)
    {
        $query = Sewa::with(['user', 'detailPenyewaan'])
            ->whereIn('status', ['selesai', 'dibatalkan']);

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('no_kwitansi', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', function($uq) use ($request) {
                      $uq->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Sorting
        if ($request->sort == 'oldest') {
            $query->orderBy('tanggal_transaksi', 'asc');
        } else {
            $query->orderBy('tanggal_transaksi', 'desc');
        }

        $sewas = $query->get();

        return view('admin.sewa.riwayat', compact('sewas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::orderBy('name', 'asc')->get();
        
        // Only show available cars (status = tersedia)
        $mobils = Mobil::available()
            ->orderBy('merk_mobil')
            ->get();
            
        return view('admin.sewa.create', compact('users', 'mobils'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'keterangan' => 'nullable|string|max:100',
            'no_polisi' => 'required|exists:mobil,no_polisi',
            'waktu_sewa' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $mobil = Mobil::where('no_polisi', $validated['no_polisi'])->first();

        // Check if car is available
        if (!$mobil->isAvailable()) {
            return back()->with('error', 'Mobil tidak tersedia untuk disewa (Sedang disewa atau maintenance).');
        }

        // Use transaction to ensure data integrity
        \Illuminate\Support\Facades\DB::transaction(function() use ($validated, $mobil) {
            // Generate no_kwitansi - find max number
            $maxKwitansi = Sewa::selectRaw("MAX(CAST(SUBSTRING(no_kwitansi, 4) AS UNSIGNED)) as max_num")->lockForUpdate()->value('max_num');
            $nextNumber = ($maxKwitansi ?? 0) + 1;
            $noKwitansi = 'KW-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            // Create sewa
            Sewa::create([
                'no_kwitansi' => $noKwitansi,
                'user_id' => $validated['user_id'],
                'tanggal_transaksi' => now(),
                'keterangan' => $validated['keterangan'] ?? 'Penyewaan Mobil',
                'status' => 'pending',
            ]);

            // Calculate jumlah
            $jumlah = $mobil->harga_sewa * $validated['waktu_sewa'];

            // Create detail penyewaan
            DetailPenyewaan::create([
                'no_kwitansi' => $noKwitansi,
                'no_polisi' => $validated['no_polisi'],
                'waktu_sewa' => $validated['waktu_sewa'],
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali' => $validated['tanggal_kembali'],
                'jumlah' => $jumlah,
            ]);

            // Auto-update car status to 'disewa' - using Query Builder to force update
            Mobil::where('no_polisi', $validated['no_polisi'])->update(['status' => 'disewa']);
        });
        
        // Get the latest created kwitansi for this car to redirect
        // Since we are inside transaction block closure, we need to retrieve it again or pass it out.
        // Easier way: Get the latest kwitansi number again or just recalculate, 
        // BUT better: let's move $noKwitansi generation outside or return it from transaction.
        
        $lastSewa = Sewa::latest('created_at')->first();

        return redirect()->route('sewa.detail', $lastSewa->no_kwitansi)
            ->with('success', 'Pesanan berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sewa $sewa)
    {
        return redirect()->route('sewa.detail', $sewa->no_kwitansi);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sewa $sewa)
    {
        $users = User::orderBy('name', 'asc')->get();
        return view('admin.sewa.edit', compact('sewa', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sewa $sewa)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal_transaksi' => 'required|date',
            'keterangan' => 'nullable|string|max:100',
        ]);

        $sewa->update($validated);

        return redirect()->route('sewa.index')
            ->with('success', 'Sewa berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Sewa $sewa)
    {
        $sewa->delete();

        // Check if request came from riwayat page
        $from = $request->query('from');
        if ($from === 'riwayat') {
            return redirect()->route('sewa.riwayat')
                ->with('success', 'Data riwayat berhasil dihapus!');
        }

        return redirect()->route('sewa.index')
            ->with('success', 'Sewa berhasil dihapus!');
    }

    /**
     * Show detail sewa page.
     */
    public function detail($no_kwitansi)
    {
        $sewa = Sewa::with(['user', 'detailPenyewaan.mobil'])
            ->where('no_kwitansi', $no_kwitansi)
            ->firstOrFail();
        
        // Get mobil yang sedang dipinjam di ORDER LAIN (bukan pesanan ini)
        $mobilDipinjam = DetailPenyewaan::whereHas('sewa', function($q) use ($no_kwitansi) {
            $q->whereIn('status', ['pending', 'menunggu_verifikasi', 'dikonfirmasi'])
              ->where('no_kwitansi', '!=', $no_kwitansi); // ONLY exclude dari order lain
        })->pluck('no_polisi')->unique()->toArray();

        // Filter mobil yang tersedia (mobil yang tidak sedang dipinjam di order lain)
        $mobils = Mobil::whereNotIn('no_polisi', $mobilDipinjam)
            ->orderBy('merk_mobil', 'asc')
            ->get();

        // Calculate total
        $total = $sewa->detailPenyewaan->sum('jumlah');
        $terbilang = ucwords(Sewa::terbilang($total)) . ' Rupiah';

        // Update sewa with totals
        $sewa->update([
            'uang_sejumlah' => $total,
            'terbilang' => $terbilang,
        ]);

        return view('admin.sewa.detail', compact('sewa', 'mobils', 'total', 'terbilang'));
    }

    /**
     * Show cetak kwitansi page.
     */
    public function cetak($no_kwitansi)
    {
        $sewa = Sewa::with(['user', 'detailPenyewaan.mobil'])
            ->where('no_kwitansi', $no_kwitansi)
            ->firstOrFail();

        $total = $sewa->detailPenyewaan->sum('jumlah');
        $terbilang = ucwords(Sewa::terbilang($total)) . ' Rupiah';

        return view('admin.sewa.cetak', compact('sewa', 'total', 'terbilang'));
    }

    /**
     * Update order status.
     */
    public function updateStatus(Request $request, $no_kwitansi)
    {
        $sewa = Sewa::where('no_kwitansi', $no_kwitansi)->with('detailPenyewaan')->firstOrFail();
        
        $validated = $request->validate([
            'status' => 'required|in:pending,menunggu_verifikasi,dikonfirmasi,selesai,dibatalkan'
        ]);

        $oldStatus = $sewa->status;
        $newStatus = $validated['status'];

        // Update order status
        $sewa->update(['status' => $newStatus]);

        // Auto-update car status based on order status
        foreach ($sewa->detailPenyewaan as $detail) {
            $mobil = Mobil::where('no_polisi', $detail->no_polisi)->first();
            
            if ($mobil) {
                // If order is completed or cancelled, return car to 'tersedia'
                if (in_array($newStatus, ['selesai', 'dibatalkan'])) {
                    if ($mobil->status == 'disewa') {
                        $mobil->update(['status' => 'tersedia']);
                    }
                }
                // If order moves to active status, set car to 'disewa'
                elseif (in_array($newStatus, ['pending', 'menunggu_verifikasi', 'dikonfirmasi'])) {
                    if ($mobil->status == 'tersedia') {
                        $mobil->update(['status' => 'disewa']);
                    }
                }
            }
        }

        return back()->with('success', 'Status pesanan berhasil diubah!');
    }

    /**
     * Admin upload bukti pembayaran on behalf of customer.
     */
    public function uploadBukti(Request $request, $no_kwitansi)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $sewa = Sewa::where('no_kwitansi', $no_kwitansi)
            ->whereIn('status', ['pending', 'menunggu_verifikasi'])
            ->firstOrFail();

        // Delete old payment proof if exists
        if ($sewa->bukti_pembayaran && file_exists(public_path($sewa->bukti_pembayaran))) {
            unlink(public_path($sewa->bukti_pembayaran));
        }

        // Save new payment proof
        $file = $request->file('bukti_pembayaran');
        $filename = 'bukti_' . $no_kwitansi . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/pembayaran'), $filename);

        // Update sewa
        $sewa->update([
            'bukti_pembayaran' => 'uploads/pembayaran/' . $filename,
            'tanggal_bayar' => now(),
            'status' => 'menunggu_verifikasi',
        ]);

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diupload!');
    }
}
