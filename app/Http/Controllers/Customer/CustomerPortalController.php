<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Mobil;
use App\Models\Sewa;
use App\Models\DetailPenyewaan;

class CustomerPortalController extends Controller
{
    /**
     * Customer dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();
        $totalPesanan = Sewa::where('user_id', $user->id)->count();
        $pesananPending = Sewa::where('user_id', $user->id)->where('status', 'pending')->count();
        $pesananSelesai = Sewa::where('user_id', $user->id)->where('status', 'selesai')->count();
        
        $pesananTerbaru = Sewa::where('user_id', $user->id)
            ->with('detailPenyewaan.mobil')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('customer.dashboard', compact(
            'user', 'totalPesanan', 'pesananPending', 'pesananSelesai', 'pesananTerbaru'
        ));
    }

    /**
     * Show car catalog.
     */
    public function katalog()
    {
        // Only show available cars (status = tersedia)
        $mobils = Mobil::available()
            ->orderBy('merk_mobil')
            ->get();

        return view('customer.katalog', compact('mobils'));
    }

    /**
     * Show customer orders.
     */
    public function pesanan(Request $request)
    {
        $user = Auth::user();
        $query = Sewa::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'menunggu_verifikasi', 'dikonfirmasi'])
            ->with('detailPenyewaan.mobil');

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('no_kwitansi', 'like', '%' . $request->search . '%')
                  ->orWhereHas('detailPenyewaan.mobil', function($mq) use ($request) {
                      $mq->where('merk_mobil', 'like', '%' . $request->search . '%');
                  });
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Sorting
        if ($request->sort == 'oldest') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $pesanans = $query->get();

        return view('customer.pesanan.index', compact('pesanans'));
    }

    /**
     * Show create order form.
     */
    public function createPesanan(Request $request)
    {
        // Only show available cars (status = tersedia)
        $mobils = Mobil::available()
            ->orderBy('merk_mobil')
            ->get();

        // Check if a car was pre-selected from catalog/landing
        $selectedMobil = null;
        if ($request->has('mobil')) {
            $selectedMobil = Mobil::where('no_polisi', $request->mobil)
                ->available()
                ->first();
        }

        return view('customer.pesanan.create', compact('mobils', 'selectedMobil'));
    }

    /**
     * Store new order.
     */
    public function storePesanan(Request $request)
    {
        $validated = $request->validate([
            'no_polisi' => ['required', 'exists:mobil,no_polisi'],
            'waktu_sewa' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
        ]);

        $user = Auth::user();
        $mobil = Mobil::where('no_polisi', $validated['no_polisi'])->first();

        // Check if car is available
        if (!$mobil->isAvailable()) {
            return back()->with('error', 'Mobil tidak tersedia untuk disewa.');
        }

        // Generate no_kwitansi - find max number
        $maxKwitansi = Sewa::selectRaw("MAX(CAST(SUBSTRING(no_kwitansi, 4) AS UNSIGNED)) as max_num")->value('max_num');
        $nextNumber = ($maxKwitansi ?? 0) + 1;
        $noKwitansi = 'KW-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        // Create sewa
        $sewa = Sewa::create([
            'no_kwitansi' => $noKwitansi,
            'user_id' => $user->id,
            'tanggal_transaksi' => now(),
            'keterangan' => 'Penyewaan Mobil',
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

        // Auto-update car status to 'disewa'
        $mobil->update(['status' => 'disewa']);

        return redirect()->route('customer.pesanan.show', $noKwitansi)->with('success', 'Pesanan berhasil dibuat! Silakan upload bukti pembayaran.');
    }

    /**
     * Show order detail.
     */
    public function showPesanan($no_kwitansi)
    {
        $user = Auth::user();
        $pesanan = Sewa::where('no_kwitansi', $no_kwitansi)
            ->where('user_id', $user->id)
            ->with('detailPenyewaan.mobil')
            ->firstOrFail();

        $total = $pesanan->hitungTotal();

        return view('customer.pesanan.show', compact('pesanan', 'total'));
    }

    /**
     * Show order history.
     */
    public function riwayat(Request $request)
    {
        $user = Auth::user();
        $query = Sewa::where('user_id', $user->id)
            ->whereIn('status', ['selesai', 'dibatalkan'])
            ->with('detailPenyewaan.mobil');

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('no_kwitansi', 'like', '%' . $request->search . '%')
                  ->orWhereHas('detailPenyewaan.mobil', function($mq) use ($request) {
                      $mq->where('merk_mobil', 'like', '%' . $request->search . '%');
                  });
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Sorting
        if ($request->sort == 'oldest') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $riwayat = $query->get();

        return view('customer.riwayat', compact('riwayat'));
    }

    /**
     * Cancel order (only if pending or waiting verification).
     */
    public function cancelPesanan($no_kwitansi)
    {
        $user = Auth::user();
        $pesanan = Sewa::where('no_kwitansi', $no_kwitansi)
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'menunggu_verifikasi'])
            ->with('detailPenyewaan')
            ->firstOrFail();

        $pesanan->update(['status' => 'dibatalkan']);

        // Auto-return all cars to 'tersedia' status
        foreach ($pesanan->detailPenyewaan as $detail) {
            $mobil = Mobil::where('no_polisi', $detail->no_polisi)->first();
            if ($mobil && $mobil->status == 'disewa') {
                $mobil->update(['status' => 'tersedia']);
            }
        }

        return redirect()->route('customer.pesanan')->with('success', 'Pesanan berhasil dibatalkan.');
    }

    /**
     * Upload payment proof.
     */
    public function uploadPembayaran(Request $request, $no_kwitansi)
    {
        $user = Auth::user();
        $pesanan = Sewa::where('no_kwitansi', $no_kwitansi)
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'menunggu_verifikasi']) // Allow upload/edit for both statuses
            ->firstOrFail();

        $request->validate([
            'bukti_pembayaran' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);

        // Delete old payment proof if exists (for edit functionality)
        if ($pesanan->bukti_pembayaran && file_exists(public_path($pesanan->bukti_pembayaran))) {
            unlink(public_path($pesanan->bukti_pembayaran));
        }

        // Store the file directly to public folder
        $file = $request->file('bukti_pembayaran');
        $filename = $no_kwitansi . '_' . time() . '.' . $file->getClientOriginalExtension();
        
        // Ensure directory exists
        $uploadPath = public_path('uploads/pembayaran');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }
        $file->move($uploadPath, $filename);

        // Update pesanan
        $pesanan->update([
            'bukti_pembayaran' => 'uploads/pembayaran/' . $filename,
            'tanggal_bayar' => now(),
            'status' => 'menunggu_verifikasi',
        ]);

        return redirect()->route('customer.pesanan.show', $no_kwitansi)
            ->with('success', 'Bukti pembayaran berhasil diupload! Menunggu verifikasi admin.');
    }

    /**
     * Show cetak kwitansi page.
     */
    public function cetak($no_kwitansi)
    {
        $user = Auth::user();
        $sewa = Sewa::with(['user', 'detailPenyewaan.mobil'])
            ->where('no_kwitansi', $no_kwitansi)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $total = $sewa->detailPenyewaan->sum('jumlah');
        $terbilang = ucwords(Sewa::terbilang($total)) . ' Rupiah';

        return view('admin.sewa.cetak', compact('sewa', 'total', 'terbilang'));
    }
}
