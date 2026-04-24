<?php

namespace App\Http\Controllers;

use App\Models\ProcurementItem; // Pastikan model ini ada
use App\Models\Procurement;    // Model yang menghubungkan pengadaan
use Illuminate\Http\Request;

class ProcurementItemController extends Controller
{
    // Menampilkan daftar item dalam pengadaan
    public function index($procurement_id)
{
    // Ambil semua item berdasarkan procurement_id
    $items = ProcurementItem::where('procurement_id', $procurement_id)->get();

    // Ambil data pengadaan (procurements)
    $procurements = Procurement::all();  // Mendapatkan semua data pengadaan

    // Kembalikan view dengan data items dan procurements
    return view('procurements.items.index', compact('items', 'procurements'));
}

    
    // Menambahkan item ke pengadaan
    public function store(Request $request, $procurement_id)
    {
        // Validasi input
        $request->validate([
            'item_id'  => 'required|exists:items,id',  // Pastikan item_id ada dalam tabel items
            'quantity' => 'required|integer|min:1',    // Validasi jumlah
            'price'    => 'required|numeric|min:0',    // Validasi harga
        ]);

        // Ambil data pengadaan berdasarkan procurement_id
        $procurement = Procurement::findOrFail($procurement_id);
        
        // Menambahkan item ke pengadaan melalui pivot table
        $procurement->items()->attach($request->item_id, [
            'quantity' => $request->quantity,
            'price'    => $request->price,
        ]);

        // Redirect kembali dengan pesan sukses
        return redirect()->route('procurements.items.index', $procurement_id)
                         ->with('success', 'Item berhasil ditambahkan');
    }

    // Menghapus item dari pengadaan
    public function destroy($procurement_id, $item_id)
    {
        // Cari item pengadaan berdasarkan procurement_id dan item_id
        $procurementItem = ProcurementItem::where('procurement_id', $procurement_id)
                                          ->where('item_id', $item_id)
                                          ->first();

        if (!$procurementItem) {
            return redirect()->route('procurements.items.index', $procurement_id)
                             ->with('error', 'Item tidak ditemukan dalam pengadaan');
        }

        // Hapus item pengadaan
        $procurementItem->delete();

        // Redirect kembali dengan pesan sukses
        return redirect()->route('procurements.items.index', $procurement_id)
                         ->with('success', 'Item berhasil dihapus dari pengadaan');
    }
}
