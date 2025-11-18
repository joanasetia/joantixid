@extends('templates.app')

@section('content')
<div class="container my-5">
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('staff.promos.export') }}" class="btn btn-secondary me-2">Export(.xlsx)</a>
        <a href="{{ route('staff.promos.create') }}" class="btn btn-success">Tambah Data</a>
        <a href="{{ route('staff.promos.trash') }}" class="btn btn-success">Sampah</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-responsive">
        <thead>
            <tr>
                <th>#</th>
                <th>Kode Promo</th>
                <th>Jumlah Potongan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($promos as $key => $promo)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $promo->promo_code }}</td>
                    <td>
                        @if ($promo->type == 'percent')
                            {{ $promo->discount }} %
                        @else
                            Rp {{ number_format($promo->discount, 0, ',', '.') }}
                        @endif
                    </td>
                    <td>
                        @if ($promo->actived == 1)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('staff.promos.edit', $promo->id) }}" class="btn btn-primary btn-sm">Edit</a>
                        <form action="{{ route('staff.promos.destroy', $promo->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data promo</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection