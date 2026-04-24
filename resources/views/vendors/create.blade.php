@extends('layouts.app')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
@section('content')
<div class="container mt-5">
    <h1>Tambah Vendor Baru</h1>
    <form action="{{ route('vendors.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama Vendor</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="address" class="form-label">Alamat</label>
            <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3" required>{{ old('address') }}</textarea>
            @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="contact" class="form-label">Kontak</label>
            <input type="text" class="form-control @error('contact') is-invalid @enderror" id="contact" name="contact" value="{{ old('contact') }}" required>
            @error('contact')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status Vendor</label>
            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                <option value="active" @selected(old('status') == 'active')>Aktif</option>
                <option value="inactive" @selected(old('status') == 'inactive')>Non-Aktif</option>
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <!-- Tombol Batal -->
        <a href="{{ route('vendors.index') }}" class="btn btn-secondary ms-2">Batal</a> <!-- Tombol Batal mengarah ke halaman daftar vendor -->
    </form>
</div>
@endsection
