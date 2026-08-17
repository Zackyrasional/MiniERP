@extends('layouts.app')

@section('title', 'Login Sistem')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 70vh;">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h4 class="fw-bold mb-1 text-primary">MINI ERP</h4>
                        <p class="text-muted small mb-0">PT Adya Group - Sistem Informasi</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 small">Email atau Password salah!</div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Alamat Email</label>
                            <input type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus placeholder="Masukkan email...">
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold">Password</label>
                            <input type="password" class="form-control" name="password" required placeholder="Masukkan password...">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary fw-bold">Masuk ke Sistem</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection