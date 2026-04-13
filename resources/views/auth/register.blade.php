@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center vh-100">

        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-4">

                <div class="card-body p-5">

                    <h3 class="text-center mb-4 fw-bold">Register</h3>

                    <form method="POST" action="/register">
                        @csrf

                        {{-- NAME --}}
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="name"
                                   class="form-control rounded-3 @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" required>

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- EMAIL --}}
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                   class="form-control rounded-3 @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" required>

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- PASSWORD --}}
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password"
                                   class="form-control rounded-3 @error('password') is-invalid @enderror"
                                   required>

                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- CONFIRM PASSWORD --}}
                        <div class="mb-4">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation"
                                   class="form-control rounded-3" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100 rounded-3">
                            Register
                        </button>

                    </form>

                    <p class="text-center mt-3">
                        Sudah punya akun? <a href="/login">Login</a>
                    </p>

                </div>

            </div>
        </div>

    </div>
</div>
@endsection
