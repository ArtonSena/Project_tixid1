@extends('templates.app')

@section('content')
<div class="container my-5">
    <h5 class="mb-3">Edit Promo</h5>
    <form method="POST" action="{{ route('staff.promos.update', $promo->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="promo_code" class="form-label">Kode Promo</label>
        <input type="text" class="form-control" id="promo_code" name="promo_code" value="{{ old('promo_code', $promo->promo_code) }}" required>
    </div>
    <div class="mb-3">
        <label for="type" class="form-label">Tipe Promo</label>
        <select class="form-control" id="type" name="type" required>
            <option value="persen" {{ $promo->type == 'persen' ? 'selected' : '' }}>Persen </option>
            <option value="rupiah" {{ $promo->type == 'rupiah' ? 'selected' : '' }}>Rupiah </option>
        </select>
    </div>
    <div class="mb-3">
        <label for="discount" class="form-label">Jumlah Diskon</label>
        <input type="number" class="form-control" id="discount" name="discount" min="0" value="{{ old('discount', $promo->discount) }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
</div>
@endsection