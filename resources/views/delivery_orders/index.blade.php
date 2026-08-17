@extends('layouts.app')
@section('title', 'Data Logistik')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold">Daftar Delivery Order (DO)</h3>
        <a href="{{ url('/delivery_orders/create') }}" class="btn btn-primary fw-bold">+ Buat DO Baru</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Driver</th>
                        <th>Plat Truk</th>
                        <th>Tujuan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($deliveryOrders as $do)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-bold">{{ $do->driver_name }}</td>
                            <td><span class="badge bg-secondary">{{ $do->truck_plate }}</span></td>
                            <td>{{ $do->destination }}</td>
                            <td>
                                @php
                                    $badgeColor = match($do->status) {
                                        'pending' => 'bg-warning text-dark',
                                        'in_transit' => 'bg-info text-dark',
                                        'delivered' => 'bg-success',
                                        default => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $badgeColor }}">{{ strtoupper(str_replace('_', ' ', $do->status)) }}</span>
                            </td>
                            <td>{{ $do->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    @if ($do->status !== 'delivered')
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">Ubah Status</button>
                                            <ul class="dropdown-menu">
                                                @if ($do->status !== 'pending')
                                                    <li>
                                                        <form action="{{ url('/delivery_orders/'.$do->id.'/update-status') }}" method="POST">
                                                            @csrf @method('PATCH')
                                                            <input type="hidden" name="status" value="pending">
                                                            <button type="submit" class="dropdown-item">Pending</button>
                                                        </form>
                                                    </li>
                                                @endif
                                                @if ($do->status !== 'in_transit')
                                                    <li>
                                                        <form action="{{ url('/delivery_orders/'.$do->id.'/update-status') }}" method="POST">
                                                            @csrf @method('PATCH')
                                                            <input type="hidden" name="status" value="in_transit">
                                                            <button type="submit" class="dropdown-item text-info fw-bold">In Transit</button>
                                                        </form>
                                                    </li>
                                                @endif
                                                <li>
                                                    <form action="{{ url('/delivery_orders/'.$do->id.'/update-status') }}" method="POST">
                                                        @csrf @method('PATCH')
                                                        <input type="hidden" name="status" value="delivered">
                                                        <button type="submit" class="dropdown-item text-success fw-bold">Delivered</button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    @endif
                                    <a href="{{ url('/delivery_orders/'.$do->id.'/print') }}" target="_blank" class="btn btn-sm btn-dark">Cetak PDF</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data surat jalan (DO).</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection