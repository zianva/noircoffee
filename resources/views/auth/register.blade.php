@extends('layouts.app')

@section('content')

<style>
    .register-bg {
        min-height: 100vh;
        background-color: #3B1F24; /* coklat polos */
    }

    .register-card {
        background: rgba(231, 212, 187, 0.75);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        box-shadow: 0 25px 50px rgba(0,0,0,0.4);
    }

    .register-card .form-control {
        background: rgba(255,255,255,0.9);
        border-radius: 14px;
        border: 1px solid #cbb89f;
    }
</style>

<div class="register-bg d-flex align-items-center justify-content-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">

                <div class="card border-0 rounded-4 register-card">
                    <div class="card-header text-center border-0 rounded-top-4" style="background:#29281E;">
                        <h4 class="mb-0 fw-bold" style="color:#E7D4BB;">
                            Daftar Akun Noir Coffee
                        </h4>
                    </div>

                    <div class="card-body px-4 py-4">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            {{-- NAME --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama</label>
                                <input type="text"
                                    class="form-control @error('name') is-invalid @enderror"
                                    name="name" value="{{ old('name') }}" required autofocus>

                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- EMAIL --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email') }}" required>

                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- PASSWORD --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Password</label>
                                <input type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    name="password" required>

                                @error('password')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- CONFIRM PASSWORD --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Konfirmasi Password</label>
                                <input type="password"
                                    class="form-control"
                                    name="password_confirmation" required>
                            </div>

                            {{-- BUTTON --}}
                            <div class="d-grid gap-2">
                                <button type="submit"
                                    class="btn fw-bold rounded-pill"
                                    style="background:#48252F;color:#E7D4BB;">
                                    Daftar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
