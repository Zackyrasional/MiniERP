@extends('layouts.app')
@section('title', 'Ajukan Dana')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white fw-bold py-3">Form Pengajuan Dana</div>
                <div class="card-body p-4">
                    <form action="{{ url('/fund_requests') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Keperluan Dana</label>
                            <input type="text" class="form-control" name="purpose" placeholder="Contoh: Beli bensin operasional truk..." required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Jumlah Dana (Rp)</label>
                            <input type="number" class="form-control" name="amount" placeholder="Contoh: 500000" min="0" required>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <a href="{{ url('/fund_requests') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-success fw-bold">Kirim Pengajuan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection