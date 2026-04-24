<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} | @yield('title')</title>

    <!-- Link Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Vite untuk asset CSS dan JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Font Awesome untuk ikon -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        /* Menghapus margin dan padding pada html dan body */
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        /* Mengatur konten utama agar mengisi ruang yang tersisa */
        #main-content {
            flex-grow: 1;
        }

        /* Sidebar */
        .offcanvas-start {
            width: 250px;
        }

        /* Tombol Hamburger */
        .sidebar-toggle {
            position: fixed;
            top: 10px;
            left: 15px;
            z-index: 1060; /* pastikan lebih tinggi dari sidebar */
            background: none;
            border: none;
            font-size: 24px;
            color: #343a40;
            cursor: pointer;
            transition: left 0.3s ease; /* animasi perpindahan */
        }

        /* Saat sidebar aktif, tombol hamburger ikut bergeser */
        body.offcanvas-active .sidebar-toggle {
            left: 255px; /* sidebar width (250px) + sedikit margin */
        }

        /* Menyembunyikan tombol hamburger pada halaman dashboard */
        body.dashboard-page .sidebar-toggle {
            display: none;
        }

        /* Sidebar aktif */
        body.offcanvas-active {
            overflow-x: hidden;
            margin-left: 250px;
            transition: margin-left 0.3s ease;
        }

        /* Menyembunyikan backdrop offcanvas */
        .offcanvas-backdrop {
            background-color: transparent !important;
        }

        /* Footer */
        footer {
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 10px 0;
        }
    </style>

</head>

<body class="@yield('body_class', '')">
    <!-- Tombol Hamburger -->
    <button class="sidebar-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar">
        &#9776;
    </button>


    <!-- Sidebar Navigasi -->
    <div class="offcanvas offcanvas-start bg-dark text-white p-3" tabindex="-1" id="sidebar" aria-labelledby="sidebarLabel">
        <h4 class="text-center mb-4">SIMPEBA</h4>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('vendors.index') }}">
                    <i class="fas fa-building"></i> Vendor
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('procurements.index') }}">
                    <i class="fas fa-box-open"></i> Pengadaan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('reports.index') }}">
                    <i class="fas fa-file-alt"></i> Laporan
                </a>
            </li>
        </ul>
    </div>

    <!-- Navigation Menu (Profile and Logout) -->
    @include('layouts.navigation') <!-- Tambahkan ini untuk menampilkan menu profile dan logout -->

    <!-- Konten Utama -->
    <div class="container-fluid p-4" id="main-content">
        @yield('content')
    </div>

    <!-- Script Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.min.js"></script>

    <!-- Script untuk Mengontrol Pergeseran Konten Saat Sidebar Dibuka -->
    <script>
        var offcanvas = document.getElementById('sidebar');
        var bsOffcanvas = new bootstrap.Offcanvas(offcanvas);

        offcanvas.addEventListener('show.bs.offcanvas', function () {
            document.body.classList.add('offcanvas-active');
        });

        offcanvas.addEventListener('hidden.bs.offcanvas', function () {
            document.body.classList.remove('offcanvas-active');
        });
    </script>

    <!-- Menampilkan Footer -->
    @yield('footer')
</body>

</html>
