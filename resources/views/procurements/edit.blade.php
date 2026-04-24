@extends('layouts.app')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
@section('content')
<div class="container mt-5">
    <h1>Edit Pengadaan Barang</h1>

    <form action="{{ route('procurements.update', $procurement->id) }}" method="POST">
        @csrf
        @method('PUT') <!-- Menambahkan method PUT untuk update -->

        <div class="mb-3">
            <label for="vendor_id" class="form-label">Vendor</label>
            <select class="form-select" name="vendor_id" id="vendor_id" required>
                <option value="">Pilih Vendor</option>
                @foreach ($vendors as $vendor)
                    <option value="{{ $vendor->id }}" 
                        @if ($procurement->vendor_id == $vendor->id) selected @endif>
                        {{ $vendor->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="item_id" class="form-label">Barang</label>
            <select class="form-select" name="item_id" id="item_id" required>
                <option value="">Pilih Barang</option>
                @foreach ($items as $item)
                    <option value="{{ $item->id }}" 
                        @if ($procurement->item_id == $item->id) selected @endif>
                        {{ $item->name }} - {{ $item->description }} - Rp.{{ number_format($item->price, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="procurement_date" class="form-label">Tanggal Pengadaan</label>
            <input type="date" class="form-control" name="procurement_date" id="procurement_date" value="{{ $procurement->procurement_date }}" required>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" name="status" id="status" required>
                <option value="pending" @if($procurement->status == 'pending') selected @endif>Pending</option>
                <option value="completed" @if($procurement->status == 'completed') selected @endif>Completed</option>
                <option value="canceled" @if($procurement->status == 'canceled') selected @endif>Canceled</option>
            </select>
        </div>

        <button type="submit" class="btn btn-warning">Update</button>
        <!-- Tombol Batal -->
        <a href="{{ route('procurements.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
