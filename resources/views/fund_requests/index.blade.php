@extends('layouts.app')
@section('title', 'Data Keuangan')
@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold">Daftar Pengajuan Dana</h3>
        <div>
            @if (auth()->user()->isManager())
                <a href="{{ url('/fund_requests/export') }}" class="btn btn-success me-2">Export Excel</a>
            @endif
            <a href="{{ url('/fund_requests/create') }}" class="btn btn-primary">+ Ajukan Dana</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0 table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Pemohon</th>
                        <th>Keperluan</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th class="text-center">Aksi Manajer</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($fundRequests as $fr)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $fr->user->name ?? '-' }}</td>
                            <td>{{ $fr->purpose }}</td>
                            <td class="fw-bold text-primary">Rp {{ number_format($fr->amount, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $badgeClass = match($fr->status) {
                                        'pending' => 'bg-warning text-dark',
                                        'approved' => 'bg-success',
                                        'rejected' => 'bg-danger',
                                        default => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ strtoupper($fr->status) }}</span>
                            </td>
                            <td class="text-center">
                                @if (auth()->user()->isManager() && $fr->status === 'pending')
                                    <div class="d-flex justify-content-center gap-1">
                                        <form action="{{ url('/fund_requests/'.$fr->id.'/update-status') }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                        </form>
                                        <form action="{{ url('/fund_requests/'.$fr->id.'/update-status') }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="btn btn-sm btn-danger">Reject</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4">Belum ada data pengajuan dana.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection