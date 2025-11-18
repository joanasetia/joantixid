@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('staff.promos.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        {{-- Notifikasi sukses --}}
        @if (Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ Session::get('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <h3 class="my-3">Data SAMPAH : Promo</h3>

        <table class="table table-bordered table-striped">
            <thead>
                <tr class="text-center">
                    <th>#</th>
                    <th>Kode Promo</th>
                    <th>Total Potongan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($promos as $key => $promo)
                    <tr>
                        <td class="text-center">{{ $key + 1 }}</td>
                        <td>{{ $promo->promo_code }}</td>
                        <td>
                            @if ($promo->type === 'percent')
                                {{ $promo->discount }}%
                            @elseif ($promo->type === 'rupiah')
                                Rp {{ number_format($promo->discount, 0, ',', '.') }}
                            @else
                                {{ $promo->discount }}
                            @endif
                        </td>
                        <td class="d-flex gap-2 justify-content-center">
                            <form action="{{ route('staff.promos.restore', $promo->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm">Kembalikan</button>
                            </form>
                            <form action="{{ route('staff.promos.delete_permanent', $promo->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus promo ini secara permanen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus Selamanya</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada data promo di sampah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection