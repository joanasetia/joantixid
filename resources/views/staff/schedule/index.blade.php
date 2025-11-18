@extends('templates.app')
@section('content')
<div class="container my-5">
<div class="d-flex justify-content-end">
  <a href="{{ route('staff.schedules.trash') }}" class="btn-btn-secondary
  me-2">DATA SAMPAH</a>
  <a href="{{ route('admin.users.export') }}" class="btn btn-success">Export(.xlsx)</a>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAdd">Tambah data</button>
    </div>
    <h3 class="my-3">Data Jadwal Tayangan</h3>
    <table class="table table-bordered">
        <tr>
            <th>#</th>
            <th>Nama Bioskop</th>
            <th>Judul Film</th>
            <th>Harga</th>
            <th>Jam Tayang</th>
            <th>Aksi</th>
        </tr>
        @foreach ($schedules as $key => $schedule )
        <tr>
          <td>{{ $key+1 }}</td>
          <td>{{$schedule['cinema']['name'] ??''}}</td>
          <td>{{ $schedule['movie']['tittle'] ?? '' }}</td>
          <td>Rp.{{ number_format($schedule['price'],0,',','.') }}</td>
          <td>
            <ul>
              @foreach ($schedule['hours'] as $hours )
              <li>{{ $hours }}</li>
              @endforeach
              </ul>
          </td>
          <td class="d-flex">
            <a href="{{ route('staff.schedules.edit',$schedule['id'])}}" class="btn btn-primary">edit</a>
            <form action="{{ route('staff.schedules.delete', $schedule['id']) }}" method="POST">
              @csrf
              @method('DELETE')
            <button class="btn btn-danger ms-2">Hapus</button>
            </form>
          </td>
        </tr>
        @endforeach
    </table>
    <div class="modal fade" id="modalAdd" tabindex="-1" aria-labelledby="modalAddLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button class="modal-tittle fs-5" id="modalAddLabel">Tambah Data</button>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      @if (Session::get('success'))
      <div class="alert alert-success">{{ Session::get('success') }}</div>
        
      @endif
           <form method="POST" action="{{ route('staff.schedules.store') }}">
            @csrf
      <div class="modal-body">
   
          <div class="mb-3">
            <label for="cinema_id" class="col-form-label">Bioskop:</label>
          <select name="cinema_id" id="cinema_id" class="form-select @error('cinema_id') is-invalid
          @enderror"><option disabled hidden selected>Pilih Bioskop</option>
        @foreach ( $cinemas as $cinema )
        <option value="{{ $cinema['id'] }}">{{ $cinema['name'] }}</option>
          
        @endforeach</select>
          @error('cinema_id')
              <small class="text-danger">{{$message}}</small>
          @enderror
          </div>
          <div class="mb-3">
            <label for="movie_id" class="col-form-label">Film:</label>
            <select name="movie_id" id="movie_id" class="form-select @error('movie_id')
                is-invalid
            @enderror">
            <option disabled hidden selected>Pilih Film</option>
            @foreach ($movies as $movie )
            <option value="{{ $movie['id'] }}">{{ $movie['tittle'] }}</option>
            @endforeach
        </select>
         @error('movie_id')
              <small class="text-danger">{{$message}}</small>
          @enderror
          </div>
          <div class="mb-3">
            <label for="price" class="col-form-label">Harga:</label>
            <input type="number" name="price" id="price" class="form-select @error('price')
                is-invalid
            @enderror">
         @error('price')
              <small class="text-danger">{{$message}}</small>
          @enderror
          </div>
          <div class="mb-3">
            <label for="hours" class="form-label">Jam Tayang: </label>
            @if ($errors->has('hours.*'))
            <small class="text-danger">{{ $errors->first('hours.*') }}</small>
            @endif
            <input type="time" name="hours[]" id="hours" class="form-control @if ($errors->has('hours.*'))
            is -invalid @endif">
            <div id="additionalInput"></div>
                <span class="text-primary my-3" style="cursor: pointer" onclick="addInput()"> +  Tambah Input Jam</span>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Kirim</button>
      </div>
       </form>
    </div>
  </div>
</div>
</div>
@endsection
@push('script')
    <script>
        function addInput(){
            let content = '<input type="time" name="hours[]" id="hours" class="form-control my-2">';
            //ambil wadah
            let wrap = document.querySelector("#additionalInput"); 
            //simpan konten, tp gunakan += agar konten trs bertambah bkn mengubah
            wrap.innerHTML += content;
        }
    </script>
    @if ($errors->any())
    <script>
    let modalAdd = document.querySelector("#modalAdd");
    new bootstrap.M
    odal(modalAdd).show();
    </script>
    @endif
@endpush