<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Assuming customers are regular users (not admins)
        // You might want to filter by role if you have roles, but standard users seem to be customers.
        // For now, let's just get all users. If you have an 'admin' guard/table separately, this is fine.
        // Initial query
        $query = User::query();

        if (request('search')) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . request('search') . '%')
                  ->orWhere('email', 'like', '%' . request('search') . '%')
                  ->orWhere('no_hp', 'like', '%' . request('search') . '%');
            });
        }

        // Sorting
        if (request('sort') == 'a_z') {
            $query->orderBy('name', 'asc');
        } elseif (request('sort') == 'z_a') {
            $query->orderBy('name', 'desc');
        } else {
            // Default sorting
            $query->orderBy('id', 'desc');
        }

        $customers = $query->get();
        return view('admin.customer.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.customer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'no_hp' => 'required|string|max:20',
            'password' => 'required|string|min:6',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('customer.index')
            ->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $customer = User::findOrFail($id);
        return view('admin.customer.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $customer = User::findOrFail($id);
        return view('admin.customer.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $customer = User::findOrFail($id);
        
        $rules = [
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $customer->id,
            'no_hp' => 'required|string|max:20',
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'string|min:6';
        }

        $validated = $request->validate($rules);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $customer->update($validated);

        return redirect()->route('customer.index')
            ->with('success', 'Pelanggan berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Delete functionality disabled to preserve data integrity
        return redirect()->route('customer.index')
            ->with('error', 'Penghapusan pelanggan tidak diizinkan untuk menjaga integritas data.');
    }
}
