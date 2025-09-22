@extends('templates.app', ['title' => 'Obat || APOTEK'])

@section('content-dinamis')
    <div class="container mt-5">

        <!-- Pesan Session -->
        @if (session('success'))
            <div class="alert alert-success text-center w-50 mx-auto">
                {{ session('success') }}
            </div>
        @endif

        @if (session('failed'))
            <div class="alert alert-danger text-center w-50 mx-auto">
                {{ session('failed') }}
            </div>
        @endif

        <!-- Form Login -->
        <form action="{{ route('login.auth') }}" method="post" class="card w-50 mx-auto my-3 shadow">
            @csrf
            <div class="card-body">
                <h3 class="card-title text-center">Login</h3>

                <div class="mb-3">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}">
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password:</label>
                    <input type="password" name="password" id="password" class="form-control">
                    @error('password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100">Login</button>
            </div>
        </form>
    </div>
@endsection
