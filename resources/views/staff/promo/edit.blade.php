@extends('templates.app')

@section('content')
<div class="w-75 d-block mx-auto my-5">
    <h3>Edit Promo</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('staff.promos.update', $promo->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Kode Promo</label>
            <input type="text" name="kode_promo" class="form-control" 
                   value="{{ old('kode_promo', $promo->promo_code) }}">
        </div>

        <div class="mb-3">
            <label>Tipe Promo</label>
            <select name="tipe_promo" class="form-control">
                <option value="">Pilih</option>
                <option value="percent" {{ old('tipe_promo', $promo->type) == '%' ? 'selected' : '' }}>%</option>
                <option value="rupiah" {{ old('tipe_promo', $promo->type) == 'rupiah' ? 'selected' : '' }}>Rupiah</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Jumlah Potongan</label>
            <input type="number" name="jumlah_potongan" class="form-control" 
                   value="{{ old('jumlah_potongan', $promo->discount) }}">
        </div>

        <button type="submit" class="btn btn-primary">SIMPAN</button>
        <a href="{{ route('staff.promos.index') }}" class="btn btn-secondary">BATAL</a>
    </form>
</div>
@endsection