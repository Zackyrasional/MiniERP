\@extends('layouts.app')
@section('title', 'Buat Surat Jalan - Mode Cepat')

@section('content')
<div class="container-fluid px-4 mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold">Input Surat Jalan & Slip Timbang</h3>
        <a href="{{ url('/delivery_orders') }}" class="btn btn-secondary">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">Pastikan semua form diisi dengan benar.</div>
    @endif

    <form action="{{ url('/delivery_orders') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            
            <!-- SEBELAH KIRI: AREA PREVIEW GAMBAR -->
            <div class="col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-dark text-white fw-bold">
                        1. Unggah Foto Bukti Kertas
                    </div>
                    <div class="card-body d-flex flex-column">
                        <input class="form-control mb-3" type="file" id="document_image" name="document_image" accept="image/*" required>
                        
                        <div class="border rounded bg-light d-flex align-items-center justify-content-center flex-grow-1 overflow-hidden" style="min-height: 400px; position: relative;">
                            <span id="placeholder_text" class="text-muted fw-bold">Preview Foto Akan Muncul Di Sini</span>
                            <!-- Area gambar yang bisa di-zoom/scroll oleh staf -->
                            <img id="image_preview" src="" class="d-none w-100 h-100" style="object-fit: contain; position: absolute; top:0; left:0;" alt="Preview Kertas">
                        </div>
                    </div>
                </div>
            </div>

            <!-- SEBELAH KANAN: AREA INPUT DATA -->
            <div class="col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-primary text-white fw-bold">
                        2. Salin Data dari Foto
                    </div>
                    <div class="card-body">
                        
                        <h5 class="fw-bold text-muted border-bottom pb-2 mb-3">Informasi Kendaraan</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Plat Nomor Kendaraan</label>
                                <input type="text" class="form-control text-uppercase form-control-lg" name="truck_plate" placeholder="Contoh: BH 8899 ZA" required autofocus>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Supir / Driver</label>
                                <input type="text" class="form-control text-capitalize form-control-lg" name="driver_name" placeholder="Nama lengkap..." required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Lokasi / Tujuan Pengiriman</label>
                            <input type="text" class="form-control form-control-lg" name="destination" placeholder="Jetty / Stockpile tujuan..." required>
                        </div>

                        <h5 class="fw-bold text-muted border-bottom pb-2 mb-3 mt-4">Data Timbangan (Kg)</h5>
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-danger">Gross (Kotor)</label>
                                <input type="number" class="form-control form-control-lg weight-input" id="gross" name="gross" placeholder="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-warning">Tara (Kosong)</label>
                                <input type="number" class="form-control form-control-lg weight-input" id="tara" name="tara" placeholder="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-success">Netto (Bersih)</label>
                                <input type="number" class="form-control form-control-lg bg-light" id="netto" name="netto" placeholder="Otomatis" readonly>
                            </div>
                        </div>

                        <div class="d-grid mt-5">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold shadow">SIMPAN DATA</button>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Fitur 1: Menampilkan Preview Gambar Langsung Saat Diunggah
    document.getElementById('document_image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewImg = document.getElementById('image_preview');
                const placeholder = document.getElementById('placeholder_text');
                
                previewImg.src = e.target.result;
                previewImg.classList.remove('d-none');
                placeholder.classList.add('d-none');
            }
            reader.readAsDataURL(file);
        }
    });

    // Fitur 2: Kalkulator Otomatis Netto (Gross - Tara = Netto)
    const grossInput = document.getElementById('gross');
    const taraInput = document.getElementById('tara');
    const nettoInput = document.getElementById('netto');

    function calculateNetto() {
        const gross = parseFloat(grossInput.value) || 0;
        const tara = parseFloat(taraInput.value) || 0;
        if(gross > 0) {
            nettoInput.value = gross - tara;
        } else {
            nettoInput.value = '';
        }
    }

    grossInput.addEventListener('input', calculateNetto);
    taraInput.addEventListener('input', calculateNetto);
</script>
@endpush