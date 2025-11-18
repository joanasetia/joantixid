@extends('templates.app')

@section('content')
<div class="container mt-5">
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('failed'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('failed') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

    <div class="d-flex justify-content-between mb-3">
        <h3>Daftar User</h3>    
        <a href="{{ route('admin.users.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
        <a href="{{ route('admin.users.export') }}" class='btn btn-secondary me-2'>Export(. xlsx)</a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-success">Tambah User</a>
    </div>
    <table class="table table-bordered table-striped">
    <tr>
        <th>#</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Aksi</th>
    </tr>
    @foreach ($users as $key => $item)
        <tr>
            <td>{{ $key+1 }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->email }}</td>
            <td>{{ $item->role }}</td>
            <td class="d-flex">
                <a href="{{ route('admin.users.edit', $item->id) }}" class="btn btn-primary btn-sm">Edit</a>
                <form action="{{ route('admin.users.delete', $item->id) }}" method="POST" class="ms-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
</div>
@endsection