@extends('layouts.app')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Daftar Pengadaan Barang</h1>
        <a href="{{ route('procurements.create') }}" class="btn btn-primary">+ Tambah Barang</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Vendor</th>
                    <th>Nama Barang</th>
                    <th>Deskripsi Barang</th>
                    <th>Harga Barang</th>
                    <th>Tanggal Pengadaan</th>
                    <th>Status</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($procurements as $procurement)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $procurement->vendor ? $procurement->vendor->name : 'Vendor Tidak Ditemukan' }}</td>
                        <td>{{ $procurement->item ? $procurement->item->name : 'Barang Tidak Ditemukan' }}</td>
                        <td>{{ $procurement->item ? $procurement->item->description : 'Deskripsi Tidak Ditemukan' }}</td>
                        <td>{{ $procurement->item ? $procurement->item->price : 'Harga Tidak Ditemukan' }}</td>
                        <td>{{ $procurement->procurement_date }}</td>
                        <td>{{ $procurement->status }}</td>
                        <td>
                            <a href="{{ route('procurements.edit', $procurement->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('procurements.destroy', $procurement->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
<!-- Footer -->
@section('footer')
    <footer class="bg-dark text-white text-center py-1">
        <p>&copy; 2025 Sistem Informasi Manajemen Pengadaan Barang | Developed by STMIK IKMI</p>
    </footer>
@endsection