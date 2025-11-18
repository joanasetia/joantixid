@extends('templates.app')
@section('content')
    <div class="w-75 d-block mx-auto mt-3 p-4">
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>

        @endif
        <h5 class="text-center mb-3">tambah Data bioskop</5>
            <form method="POST" action="{{ route('admin.cinemas.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Nama bioskop</label>
                    <input type="text" name="name" id="name" class="form-control @error('name')
                       is-indalid  @enderror">
                    @error('name')

                        <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="location" class="form-label">lokasi</label>
                    <textarea name="location" id="location " rows="5" class="form-control @error('location')
                        is-invalid
                    @enderror">{{old('location')}}</textarea>
                    @error('location')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Kirim data</button>
            </form>
    </div>
@endsection