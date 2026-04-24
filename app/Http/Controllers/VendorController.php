<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::all();
        return view('vendors.index', compact('vendors'));
    }

    public function create()
    {
        return view('vendors.create');
    }

    public function store(Request $request)
    {
        Vendor::create($request->all());
        return redirect()->route('vendors.index');
    }

    public function edit(Vendor $vendor)
    {
        return view('vendors.edit', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        $vendor->update($request->all());
        return redirect()->route('vendors.index');
    }

    public function destroy(Vendor $vendor)
{
    // Periksa apakah vendor memiliki pengadaan yang terkait
    if ($vendor->procurements()->count() > 0) {
        return redirect()->route('vendors.index')->with('error', 'Vendor ini tidak dapat dihapus karena masih terdapat pengadaan yang terkait!');
    }

    // Hapus vendor jika tidak ada pengadaan terkait
    $vendor->delete();

    // Kembalikan ke halaman daftar vendor dengan pesan sukses
    return redirect()->route('vendors.index')->with('success', 'Vendor berhasil dihapus.');
}


}
