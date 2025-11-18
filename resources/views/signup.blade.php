@extends('templates.app')

@section('content')
    <form class="w-75 d-block mx-auto my-5" method="POST" action="{{route ('signup.store')}}">
        <!-- 2 column grid layout with text inputs for the first and last names -->
        @csrf
        <div class="row mb-4">
            <div class="col">
                <div data-mdb-input-init class="form-outline">
                    <input type="text" id="form3Example1" class="form-control @error('first_name') is-invalid @enderror" value="{{old('first_name')}}" name="first_name" />
                    <label class="form-label" for="form3Example1">Nama Depan</label>
                </div>
                @error('first_name')
                    {{ $message }}
                @enderror
            </div>
            <div class="col">
                <div data-mdb-input-init class="form-outline">
                    <input type="text" id="form3Example2" class="form-control @error('last_name') is-invalid @enderror" value="{{old('last_name')}}" name="last_name">
                    <label class="form-label" for="form3Example2">Nama Belakang</label>
                </div>
            </div>
        </div>
         @error('last_name')
                    {{ $message }}
                @enderror

                 @error('email')
                    {{ $message }}
                @enderror
        <!-- Email input -->
        <div data-mdb-input-init class="form-outline mb-4">
            <input type="email" id="form3Example3" class="form-control @error('email') is-invalid @enderror" value="{{old('email')}}" name="email">
            <label class="form-label" for="form3Example3">Email </label>
        </div>


        <!-- Password input -->
        <div data-mdb-input-init class="form-outline mb-4">
            <input type="password" id="form3Example4" class="form-control @error('password') is-invalid @enderror" value="{{old('password')}}" name="password">
            <label class="form-label" for="form3Example4">Password</label>
        </div>

        @error('password')
                    {{ $message }}
                @enderror

        <!-- Checkbox -->
        <div class="form-check d-flex justify-content-center mb-4">
            <input class="form-check-input me-2" type="checkbox" value="" id="form2Example33" checked />
            <label class="form-check-label" for="form2Example33">
                Subscribe to our newsletter
            </label>
        </div>

        <!-- Submit button -->
        <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block mb-4">Sign up</button>

        <!-- Register buttons -->
        <div class="text-center">
            <p>or sign up with:</p>
            <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                <i class="fab fa-facebook-f"></i>
            </button>

            <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                <i class="fab fa-google"></i>
            </button>

            <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                <i class="fab fa-twitter"></i>
            </button>

            <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                <i class="fab fa-github"></i>
            </button>
        </div>
    </form>
@endsection