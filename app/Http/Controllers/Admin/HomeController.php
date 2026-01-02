<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Mobil;
use App\Models\Sewa;
use App\Models\DetailPenyewaan;

class HomeController extends Controller
{
    /**
     * Show landing page.
     */
    public function landing()
    {
        // Only show available cars (status = tersedia)
        $mobils = Mobil::available()->latest()->get();
        return view('landing', compact('mobils'));
    }

    /**
     * Show admin dashboard.
     */
    public function dashboard()
    {
        $jumlahPelanggan = User::count();
        $jumlahMobil = Mobil::count();
        $jumlahSewa = Sewa::whereIn('status', ['pending', 'menunggu_verifikasi', 'dikonfirmasi'])->count();
        $jumlahSelesai = Sewa::where('status', 'selesai')->count();
        
        // Hitung total pendapatan dari sewa yang statusnya 'dikonfirmasi' (sedang jalan) atau 'selesai'
        $totalPendapatan = DetailPenyewaan::whereHas('sewa', function($q) {
            $q->whereIn('status', ['dikonfirmasi', 'selesai']);
        })->sum('jumlah');

        $latestSewas = Sewa::with('user')->latest('tanggal_transaksi')->take(5)->get();

        return view('admin.dashboard', compact('jumlahPelanggan', 'jumlahMobil', 'jumlahSewa', 'jumlahSelesai', 'totalPendapatan', 'latestSewas'));
    }
}
