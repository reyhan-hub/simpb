<?php
namespace App\Http\Controllers;

use App\Models\Procurement;
use App\Models\Vendor;
use App\Models\Item;
use Illuminate\Http\Request;

class ProcurementController extends Controller
{
    public function index()
    {
        // Mengambil data pengadaan dengan relasi vendor dan item
    $procurements = Procurement::with(['vendor', 'item'])->get();

    return view('procurements.index', compact('procurements'));
    }

    // Menampilkan form untuk membuat pengadaan baru
    public function create()
    {
        // Ambil semua vendor untuk dropdown
        $vendors = Vendor::all();
        $items = Item::all();  // Ambil data barang dari tabel items
        // Tampilkan halaman form untuk membuat pengadaan baru
        return view('procurements.create', compact('vendors', 'items'));
    }

     // Fungsi untuk menampilkan form edit
     public function edit($id)
     {
         // Ambil data pengadaan berdasarkan ID
         $procurement = Procurement::findOrFail($id);
 
         // Ambil semua vendor untuk dropdown
         $vendors = Vendor::all();
         // Mengambil semua data barang
         $items = Item::all();
 
         // Kirim data pengadaan dan vendor ke dalam view
         return view('procurements.edit', compact('procurement', 'vendors', 'items'));
     }

     public function store(Request $request)
{
    // Validasi input
    $request->validate([
        'vendor_id' => 'required',
        'item_id' => 'required', // Validasi item_id
        'procurement_date' => 'required|date',
        'status' => 'required',
    ]);

    // Membuat pengadaan baru
    $procurement = Procurement::create([
        'vendor_id' => $request->vendor_id,
        'item_id' => $request->item_id, // Simpan item_id
        'procurement_date' => $request->procurement_date,
        'status' => $request->status,
    ]);

    // Redirect atau memberi respon setelah berhasil
    return redirect()->route('procurements.index')->with('success', 'Pengadaan berhasil ditambahkan');
}

    public function destroy($id)
    {
        $procurement = Procurement::findOrFail($id);
        $procurement->delete();
        return redirect()->route('procurements.index')->with('success', 'Pengadaan berhasil dihapus');
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'vendor_id' => 'required',
        'item_id' => 'required',
        'procurement_date' => 'required|date',
        'status' => 'required',
    ]);

    $procurement = Procurement::findOrFail($id);
    $procurement->vendor_id = $request->vendor_id;
    $procurement->item_id = $request->item_id; // Update item_id
    $procurement->procurement_date = $request->procurement_date;
    $procurement->status = $request->status;
    $procurement->save();

    return redirect()->route('procurements.index')->with('success', 'Pengadaan berhasil diperbarui');
}

}
