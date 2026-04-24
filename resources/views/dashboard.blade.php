@extends('layouts.app')

@section('title', 'Dashboard')
@section('body_class', 'dashboard-page') <!-- Tambahkan kelas dashboard-page -->

@section('content')
<div class="container mt-5">

    <h1 class="text-center text-dark mb-5">Selamat Datang Di Sistem Informasi Manajemen Pengadaan Barang</h1>

    <!-- Menambahkan Row untuk Menampilkan Kartu dengan Gaya Modern -->
    <div class="row justify-content-center">
        <!-- Kartu Manajemen Vendor -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card shadow-sm rounded-3">
                <div class="card-body text-center">
                    <i class="fas fa-building fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Manajemen Vendor</h5>
                    <p class="card-text">Kelola semua vendor pengadaan barang dengan mudah dan efisien.</p>
                    <a href="{{ route('vendors.index') }}" class="btn btn-primary">Lihat Vendor</a>
                </div>
            </div>
        </div>

        <!-- Kartu Manajemen Pengadaan Barang -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card shadow-sm rounded-3">
                <div class="card-body text-center">
                    <i class="fas fa-box-open fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Manajemen Pengadaan Barang</h5>
                    <p class="card-text">Kelola proses pengadaan barang dengan berbagai fitur yang lengkap.</p>
                    <a href="{{ route('procurements.index') }}" class="btn btn-success">Lihat Pengadaan</a>
                </div>
            </div>
        </div>

        <!-- Kartu Laporan Pengadaan -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card shadow-sm rounded-3">
                <div class="card-body text-center">
                    <i class="fas fa-file-alt fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">Laporan Pengadaan</h5>
                    <p class="card-text">Lihat laporan pengadaan untuk memantau kinerja dan pengeluaran.</p>
                    <a href="{{ route('reports.index') }}" class="btn btn-warning">Lihat Laporan</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<!-- Footer -->
@section('footer')
    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <p>&copy; 2025 Sistem Informasi Manajemen Pengadaan Barang | Developed by STMIK IKMI</p>
    </footer>
@endsection
