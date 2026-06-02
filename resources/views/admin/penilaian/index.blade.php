@extends('layouts.app')

@section('title', 'Input Penilaian')

@section('content')
<style>
    /* 1. Kunci Utama: Membatasi tinggi seluruh area kerja agar internal scroll muncul */
    .main-matrix-wrapper {
        display: flex;
        gap: 20px;
        height: 72vh;
        /* Kunci: Membatasi tinggi maksimal panel */
        align-items: stretch;
        margin-top: 10px;
    }

    /* 2. Sidebar Bank: Tetap di kiri */
    .alt-sidebar {
        width: 280px;
        background: #1e293b;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        display: flex;
        flex-direction: column;
        flex-shrink: 0;
    }

    .alt-list-scroll {
        flex-grow: 1;
        overflow-y: auto;
        /* Scroll bank jika list panjang */
        padding: 10px;
    }

    /* Reset Button Sidebar agar tegak lurus ke bawah */
    .btn-alt-nav {
        width: 100%;
        display: block;
        padding: 14px 18px;
        margin-bottom: 6px;
        background: transparent;
        border: 1px solid transparent;
        border-radius: 12px;
        color: #94a3b8;
        text-align: left;
        font-weight: 600;
        transition: 0.2s;
    }

    .btn-alt-nav.active {
        background: rgba(56, 189, 248, 0.1) !important;
        border-color: rgba(56, 189, 248, 0.3) !important;
        color: #38bdf8 !important;
    }

    /* 3. Panel Kanan: Area Input */
    .input-panel-container {
        flex-grow: 1;
        background: #1e293b;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        /* Mencegah double scroll */
    }

    /* Header Panel (Nama Bank & Tombol Simpan) - TETAP DI ATAS */
    .panel-sticky-header {
        padding: 20px 25px;
        background: rgba(0, 0, 0, 0.2);
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-shrink: 0;
        /* Header tidak ikut ter-scroll */
    }

    /* AREA INI YANG KITA PAKSA AGAR BISA SCROLL KE BAWAH */
    .panel-form-scroll {
        flex-grow: 1;
        overflow-y: auto !important;
        /* AKTIFKAN SCROLL DI SINI */
        padding: 25px;
        height: 100%;
        /* Memaksa mengisi ruang sisa */
    }

    /* Grid 2 Kolom (Sesuai Permintaan) */
    .grid-fields {
        display: grid;
        grid-template-columns: 1fr 1fr;
        /* Membagi tepat 2 kolom */
        gap: 20px;
        padding-bottom: 100px;
        /* Ruang ekstra agar input paling bawah tidak terpotong */
    }

    .field-card-item {
        background: rgba(15, 23, 42, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.05);
        padding: 18px;
        border-radius: 15px;
    }

    .field-card-item label {
        display: block;
        font-size: 11px;
        color: #64748b;
        font-weight: 800;
        margin-bottom: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .input-custom-style {
        width: 100%;
        background: #0f172a;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        padding: 12px 15px;
        color: #fff;
        font-weight: 700;
        font-size: 16px;
    }

    .input-custom-style:focus {
        outline: none;
        border-color: #38bdf8;
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.1);
    }

    .btn-submit-data {
        background: #38bdf8;
        color: #0f172a;
        border: none;
        padding: 12px 28px;
        border-radius: 12px;
        font-weight: 800;
        cursor: pointer;
    }
</style>

<div class="page-header">
    <h2>Input Penilaian Matriks</h2>
    <p>Isi nilai performa kriteria untuk bank digital.</p>
</div>

<form action="{{ route('penilaian.store') }}" method="POST">
    @csrf
    <div class="main-matrix-wrapper">
        <div class="alt-sidebar">
            <div class="p-3 border-bottom border-secondary border-opacity-20 fw-bold text-accent small">DAFTAR ALTERNATIF</div>
            <div class="alt-list-scroll">
                <div class="nav flex-column" id="v-tab" role="tablist">
                    @foreach($alternatifs as $index => $alt)
                    <button class="btn-alt-nav {{ $index == 0 ? 'active' : '' }}"
                        id="tab-{{ $alt->id }}"
                        data-bs-toggle="pill"
                        data-bs-target="#panel-{{ $alt->id }}"
                        type="button" role="tab">
                        <i class="bi bi-bank2 me-3"></i> {{ strtoupper($alt->nama_bank) }}
                    </button>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="input-panel-container">
            <div class="tab-content h-100">
                @foreach($alternatifs as $index => $alt)
                <div class="tab-pane fade h-100 {{ $index == 0 ? 'show active' : '' }}"
                    id="panel-{{ $alt->id }}"
                    role="tabpanel">

                    <div class="panel-sticky-header">
                        <h4 class="mb-0 fw-bold text-white">Bank: {{ strtoupper($alt->nama_bank) }}</h4>
                        <button type="submit" class="btn-submit-data">SIMPAN SEMUA</button>
                    </div>

                    <div class="panel-form-scroll">
                        <div class="grid-fields">
                            @foreach($subKriterias as $sub)
                            @php $val = $existingValues[$alt->id][$sub->id] ?? ''; @endphp
                            <div class="field-card-item">
                                <label>{{ $sub->nama_sub }}</label>
                                <input type="number" step="0.01"
                                    name="nilai[{{ $alt->id }}][{{ $sub->id }}]"
                                    value="{{ $val }}"
                                    class="input-custom-style" required>

                            </div>
                            @endforeach
                        </div>
                    </div>

                </div>
                @endforeach
            </div>
        </div>
    </div>
</form>

@if(session('success'))
<div class="alert alert-success mt-3">Data berhasil disimpan!</div>
@endif
@endsection