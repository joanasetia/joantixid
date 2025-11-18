@extends('templates.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex jestify-content-end">
        <a href="{{ route('admin.cinemas.create') }}"class="btn btn-succes">Tambah Data</a>
        <a href="{{ route('admin.cinemas.trash') }}"class="btn btn-primary"> Data Sampah</a>
    </div>
    @if (Session::get('success'))
    <div class="alert alert-success">{{ Session::get('success') }}</div>
        
    @endif
    <table class="table table-responsive table-bordered mt-3">
        <tr>
            <th>#</th>
              <th>Nama bioskop</th>
                <th>Lokasi</th>
                  <th>Aksi</th>
        </tr>
        @foreach ($cinemas as $key => $item)
        <tr>
            <td>{{ $key+1 }}</td>
            <td>{{ $item['name'] }}</td>
            <td>{{ $item['location'] }}</td>
            <td class="d-flex justify-content-center">
                <a href="{{ route('admin.cinemas.edit',$item['id']) }}" class="btn btn-primary">edit</a>
                <form action="{{ route('admin.cinemas.delete',$item['id']) }}" method="post">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger ms-2">Hapus</a>
                </form>
            </td>
        </tr>  
        @endforeach
    </table>         
</div>
@endsection