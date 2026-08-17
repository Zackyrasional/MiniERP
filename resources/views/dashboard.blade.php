@extends('layouts.app')
@section('title', 'Dashboard Bos')
@section('content')
<div class="container mt-5 text-center">
    <h1 class="fw-bold">Selamat Datang di Ruang Kendali, Bos!</h1>
    <p class="text-muted mt-3">Pantau pergerakan logistik atau setujui pengajuan dana operasional.</p>
    
    <div class="row justify-content-center mt-5">
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm border-0 bg-primary text-white p-4">
                <h3>Logistik</h3>
                <p>Pantau Surat Jalan (DO) dan cetak PDF.</p>
                <a href="{{ url('/delivery_orders') }}" class="btn btn-light fw-bold mt-2">Buka Logistik</a>
            </div>
        </div>
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm border-0 bg-success text-white p-4">
                <h3>Keuangan</h3>
                <p>Setujui dana & unduh laporan Excel.</p>
                <a href="{{ url('/fund_requests') }}" class="btn btn-light fw-bold mt-2">Buka Keuangan</a>
            </div>
        </div>
    </div>
</div>
@endsection