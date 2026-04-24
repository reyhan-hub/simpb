@extends('layouts.app')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengadaan</title>
 </head>
<body>
<br>
<br>
    <h1>Laporan Pengadaan Barang</h1>
    
    <!-- Form untuk memilih tanggal -->
    <form method="GET" action="{{ route('reports.index') }}">
        <div class="mb-3">
            <label for="date" class="form-label">Tanggal Pengadaan:</label>
            <input type="date" id="date" name="date" value="{{ request('date') }}" class="form-control">
        </div>
        
        <div class="text-end"> 
            <button type="submit" class="btn btn-primary">Cari Laporan</button>
            <!-- Tombol untuk meng-export laporan, posisi ke kanan -->
            <a class="btn btn-primary" href="{{ route('reports.export', ['date' => request('date')]) }}" target="_blank">Cetak Laporan</a>
        </div>
    </form>

    <br>

    <!-- Menampilkan tanggal yang dipilih -->
    @if(request('date'))
        <p><strong>Hasil Pencarian Untuk:</strong> {{ request('date') }}</p>
    @endif

    <!-- Tabel untuk Menampilkan Daftar Pengadaan Barang -->
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Tanggal Pengadaan</th>
                <th>Nama Vendor</th>
                <th>Nama Barang</th>
                <th>Deskripsi</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($procurements as $procurement)
                <tr>
                    <td>{{ $procurement->procurement_date }}</td>
                    <td>{{ $procurement->vendor->name }}</td>
                    <td>{{ $procurement->item->name }}</td>
                    <td>{{ $procurement->item->description }}</td>
                    <td>Rp {{ number_format($procurement->item->price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
@endsection
<!-- Footer -->
@section('footer')
    <footer class="bg-dark text-white text-center py-1">
        <p>&copy; 2025 Sistem Informasi Manajemen Pengadaan Barang | Developed by STMIK IKMI</p>
    </footer>
@endsection