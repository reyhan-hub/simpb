<?php

namespace App\Http\Controllers;

use App\Models\Procurement;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade as PDF;

class ReportController extends Controller
{
    public function index(Request $request)
{
    $date = $request->input('date');

    // Memfilter pengadaan berdasarkan tanggal yang dipilih
    $procurements = Procurement::when($date, function ($query) use ($date) {
        return $query->whereDate('procurement_date', $date);
    })
    ->get();

    return view('reports.index', compact('procurements'));
}

public function exportPDF(Request $request)
{
    $date = $request->input('date');

    $procurements = Procurement::when($date, function ($query) use ($date) {
        return $query->whereDate('procurement_date', $date);
    })
    ->get();

    return view('Cetak-laporan', compact('procurements'));
}

}
