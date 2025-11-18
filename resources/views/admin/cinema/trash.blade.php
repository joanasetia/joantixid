@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.cinemas.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        {{-- Notifikasi sukses --}}
        @if (Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ Session::get('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <h3 class="my-3">Data SAMPAH : Cinema</h3>

        <table class="table table-bordered table-striped">
            <thead>
                <tr class="text-center">
                    <th>#</th>
                    <th>Nama Cinema</th>
                    <th>Lokasi</th>
                    <th>Jumlah Studio</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cinemas as $key => $cinema)
                    <tr>
                        <td class="text-center">{{ $key + 1 }}</td>
                        <td>{{ $cinema->name }}</td>
                        <td>{{ $cinema->location }}</td>
                        <td>{{ $cinema->total_studio ?? '-' }}</td>
                        <td class="d-flex gap-2 justify-content-center">
                            {{-- Tombol kembalikan --}}
                            <form action="{{ route('admin.cinemas.restore', $cinema->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm">
                                    Kembalikan
                                </button>
                            </form>

                            {{-- Tombol hapus permanen --}}
                            <form action="{{ route('admin.cinemas.delete_permanent', $cinema->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus cinema ini secara permanen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Hapus Selamanya
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data cinema di sampah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
