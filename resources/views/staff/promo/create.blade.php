@extends('templates.app')

@section('content')
<div class="container my-5">
    <h5 class="mb-3">Tambah Promo Baru</h5>
    <form method="POST" action="{{ route('staff.promos.store') }}">
        @csrf
        <div class="mb-3">
            <label for="promo_code" class="form-label">Kode Promo</label>
            <input type="text" class="form-control @error('promo_code') is-invalid @enderror" id="promo_code" name="promo_code" required>
            @error('promo_code')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="type" class="form-label">Tipe Promo</label>
            <select class="form-control @error('type') is-invalid @enderror" id="type" name="type" required>
                <option value="persen">Persen </option>
                <option value="rupiah">Rupiah </option>
            </select>
            @error('type')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="discount" class="form-label">Jumlah Diskon</label>
            <input type="number" class="form-control @error('discount') is-invalid @enderror" id="discount" name="discount" min="0" required>
            @error('discount')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Simpan Promo</button>
    </form>
</div>
@endsection