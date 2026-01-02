<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Mobil;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Mobil::orderBy('no_polisi', 'asc');

        if (request('search')) {
            $query->where(function($q) {
                $q->where('merk_mobil', 'like', '%' . request('search') . '%')
                  ->orWhere('no_polisi', 'like', '%' . request('search') . '%');
            });
        }

        // Filter Bahan Bakar
        if (request('bahan_bakar')) {
            $query->where('bahan_bakar', request('bahan_bakar'));
        }

        // Filter Transmisi
        if (request('transmisi')) {
            $query->where('transmisi', request('transmisi'));
        }

        // Filter Status
        if (request('status')) {
            $query->where('status', request('status'));
        }

        $mobils = $query->get();
        return view('admin.mobil.index', compact('mobils'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.mobil.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_polisi' => 'required|string|max:15|unique:mobil,no_polisi',
            'merk_mobil' => 'required|string|max:50',
            'harga_sewa' => 'required|integer|min:0',
            'bahan_bakar' => 'required|string|max:50',
            'transmisi' => 'required|string|max:50',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->move(public_path('uploads/mobil'), $filename);
            $validated['gambar'] = 'uploads/mobil/' . $filename;
        }

        Mobil::create($validated);

        return redirect()->route('mobil.index')
            ->with('success', 'Mobil berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mobil $mobil)
    {
        return view('admin.mobil.show', compact('mobil'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mobil $mobil)
    {
        return view('admin.mobil.edit', compact('mobil'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mobil $mobil)
    {
        $validated = $request->validate([
            'merk_mobil' => 'required|string|max:50',
            'harga_sewa' => 'required|integer|min:0',
            'bahan_bakar' => 'required|string|max:50',
            'transmisi' => 'required|string|max:50',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            // Delete old image if exists
            if ($mobil->gambar && file_exists(public_path($mobil->gambar))) {
                unlink(public_path($mobil->gambar));
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->move(public_path('uploads/mobil'), $filename);
            $validated['gambar'] = 'uploads/mobil/' . $filename;
        }

        $mobil->update($validated);

        return redirect()->route('mobil.index')
            ->with('success', 'Mobil berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mobil $mobil)
    {
        // Delete functionality disabled to preserve data integrity
        return redirect()->route('mobil.index')
            ->with('error', 'Penghapusan mobil tidak diizinkan untuk menjaga integritas data.');
    }

    /**
     * Update car status via AJAX
     */
    public function updateStatus(Request $request, Mobil $mobil)
    {
        $validated = $request->validate([
            'status' => 'required|in:tersedia,disewa,maintenance'
        ]);

        $mobil->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Status mobil berhasil diubah!',
            'status' => $mobil->status
        ]);
    }
}
