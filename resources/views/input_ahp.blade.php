@extends('layouts.app')

@section('content')
<style>
    .ahp-container {
        animation: fadeIn 0.5s ease;
        max-width: 1150px;
        margin: 0 auto;
        padding: 20px 15px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
        padding-bottom: 25px;
        border-bottom: 1px solid var(--border);
        gap: 20px;
    }

    .page-header p {
        color: var(--text-muted);
        font-size: 14px;
        margin-bottom: 0;
    }

    .header-action-group {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .btn-back,
    .btn-detail,
    .btn-instruction {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 12px;
        text-decoration: none;
        font-size: 13px;
        transition: all 0.3s ease;
    }

    .btn-back {
        background: rgba(148, 163, 184, 0.05);
        border: 1px solid rgba(148, 163, 184, 0.2);
        color: #94a3b8;
        font-weight: 600;
    }

    .btn-instruction {
        background: rgba(56, 189, 248, 0.06);
        border: 1px solid rgba(56, 189, 248, 0.2);
        color: #38bdf8;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-instruction:hover {
        background: rgba(56, 189, 248, 0.15);
        color: #38bdf8;
    }

    .btn-detail {
        background: var(--accent);
        color: var(--navy-dark);
        font-weight: 700;
        border: none;
    }

    .btn-detail:hover {
        background: var(--accent-3);
        transform: translateY(-2px);
        color: #fff;
    }

    /* Group Card */
    .group-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 20px;
        margin-bottom: 35px;
        overflow: hidden;
        backdrop-filter: blur(10px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .card-header-custom {
        padding: 20px 28px;
        background: rgba(56, 189, 248, 0.08);
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .group-title {
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        font-size: 14px;
        color: var(--accent);
        text-transform: uppercase;
        letter-spacing: 0.1em;
    }

    .cr-badge {
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 800;
        padding: 6px 16px;
        border-radius: 20px;
        border: 1px solid transparent;
        transition: all 0.3s ease;
    }

    .cr-safe {
        background: rgba(52, 211, 153, 0.15) !important;
        color: #34d399 !important;
        border-color: rgba(52, 211, 153, 0.3) !important;
    }

    .cr-danger {
        background: rgba(248, 113, 113, 0.15) !important;
        color: #f87171 !important;
        border-color: rgba(248, 113, 113, 0.3) !important;
    }

    .comparison-row {
        padding: 22px 30px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        display: flex;
        align-items: center;
        gap: 25px;
    }

    .criteria-label {
        flex: 1;
        font-weight: 600;
        font-size: 14px;
        color: var(--text-primary);
    }

    .label-right {
        text-align: right;
    }

    .ahp-select {
        background: #0f172a;
        border: 1px solid var(--border);
        color: #fff;
        border-radius: 12px;
        padding: 11px;
        width: 100%;
        cursor: pointer;
        font-weight: 600;
    }

    .footer-action {
        position: sticky;
        bottom: 30px;
        background: rgba(15, 23, 42, 0.98);
        backdrop-filter: blur(20px);
        border: 1px solid var(--accent);
        padding: 18px 40px;
        border-radius: 100px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 50px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
        z-index: 1000;
    }

    .stat-box {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 25px;
        text-align: center;
    }

    .table-summary {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table-summary th {
        padding: 18px 25px;
        background: rgba(255, 255, 255, 0.05);
        color: #38bdf8;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        text-align: left;
    }

    .table-summary td {
        padding: 18px 25px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        color: #FFFFFF;
        font-size: 14px;
    }

    .modal-content-custom {
        background: #1e293b;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
    }

    .text-dim {
        color: #94a3b8;
    }

    .text-accent {
        color: #38bdf8;
    }

    .ahp-trackbar {
        -webkit-appearance: none;
        appearance: none;
        height: 6px;
        border-radius: 5px;
        background: #0f172a;
        border: 1px solid var(--border);
        outline: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .ahp-trackbar::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #38bdf8;
        box-shadow: 0 0 10px rgba(56, 189, 248, 0.5);
        cursor: pointer;
        transition: transform 0.1s;
    }

    .ahp-trackbar::-webkit-slider-thumb:hover {
        transform: scale(1.2);
    }

    .slider-label {
        min-height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sub-item-card {
        background: rgba(15, 23, 42, 0.6);
        /* Background lebih gelap dari card utama */
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 14px;
        transition: all 0.3s ease;
    }

    .sub-item-card:hover {
        border-color: rgba(56, 189, 248, 0.4);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        background: rgba(15, 23, 42, 0.85);
    }

    .sub-parent-container {
        background: rgba(15, 23, 42, 0.7);
        border: 1px solid rgba(56, 189, 248, 0.2);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
    }

    .sub-parent-header {
        background: rgba(56, 189, 248, 0.08);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .comparison-row {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .bg-accent-subtle {
        background: rgba(56, 189, 248, 0.15);
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="ahp-container">
    {{-- HEADER --}}
    <div class="page-header">
        <div class="header-text">
            <h2>Pembobotan AHP</h2>
            <p>Tentukan tingkat kepentingan kriteria melalui perbandingan berpasangan.</p>
        </div>

        <div class="header-action-group">
            {{-- TOMBOL PETUNJUK MODAL --}}
            <button type="button" class="btn-instruction" data-bs-toggle="modal" data-bs-target="#instructionModal">
                <i class="bi bi-info-circle-fill"></i> PETUNJUK
            </button>

            @if(request()->has('edit'))
            <a href="{{ route('ahp.form') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> KEMBALI
            </a>
            @elseif($sudahAdaBobot)
            <a href="{{ route('ahp.form', ['edit' => 'true']) }}" class="btn-detail">
                <i class="bi bi-pencil-square me-2"></i> GANTI BOBOT
            </a>
            @endif
        </div>
    </div>

    {{-- MODUL INFORMASI STATUS BOBOT --}}
    <div class="mb-4">
        @if($sudahAdaBobot)
        <div class="alert d-flex justify-content-between align-items-center shadow-sm"
            style="background: rgba(56, 189, 248, 0.05); border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 15px; padding: 15px 25px;">
            <div class="d-flex align-items-center">
                <div class="icon-circle me-3" style="background: rgba(56, 189, 248, 0.1); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-database-check text-accent" style="font-size: 20px;"></i>
                </div>
                <div>
                    <h6 class="mb-0 text-white fw-bold" style="font-size: 14px;">Bobot Global Aktif</h6>
                    <small class="text-dim" style="font-size: 12px;">
                        Sistem saat ini menggunakan preferensi pembobotan yang telah Anda simpan sebelumnya.
                    </small>
                </div>
            </div>
            <div class="text-end">
                <span class="badge" style="background: rgba(56, 189, 248, 0.1); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.2); font-size: 11px; padding: 6px 12px;">
                    <i class="bi bi-clock-history me-1"></i> Terakhir Diperbarui: {{ date('d M Y') }}
                </span>
            </div>
        </div>
        @else
        <div class="alert d-flex align-items-center"
            style="background: rgba(248, 113, 113, 0.05); border: 1px solid rgba(248, 113, 113, 0.2); border-radius: 15px; padding: 15px 25px;">
            <div class="icon-circle me-3" style="background: rgba(248, 113, 113, 0.1); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-exclamation-triangle text-danger" style="font-size: 20px;"></i>
            </div>
            <div>
                <h6 class="mb-0 text-white fw-bold" style="font-size: 14px;">Belum Ada Pembobotan Khusus</h6>
                <small class="text-dim" style="font-size: 12px;">
                    Sistem sedang menggunakan bobot default. Disarankan untuk melakukan perbandingan AHP.
                </small>
            </div>
        </div>
        @endif
    </div>

    {{-- VIEW 1: HASIL BOBOT --}}
    @if($sudahAdaBobot && !request()->has('edit'))
    {{-- 1. Ringkasan Kriteria Utama --}}
    <div class="group-card">
        <div class="card-header-custom">
            <span class="group-title">Ringkasan Kriteria Utama</span>
            <span class="cr-badge cr-safe">STATUS: KONSISTEN</span>
        </div>
        <div class="card-body-wrapper p-5">
            <div class="row g-4 justify-content-center">
                @foreach($kriteriaUtama as $k)
                <div class="col-md-4">
                    <div class="stat-box">
                        <small class="text-dim d-block mb-2">{{ $k->nama_kriteria }}</small>
                        <h2 class="text-white fw-bold mb-0">
                            {{ number_format($k->bobot_global, 4) }}
                        </h2>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- 2. Detail Sub-Kriteria --}}
    <div class="group-card">
        <div class="card-header-custom">
            <span class="group-title">Detail Bobot Global Sub-Kriteria</span>
        </div>
        <div class="p-0 table-responsive">
            <table class="table-summary">
                <thead>
                    <tr>
                        <th style="width: 30%;">Kriteria Induk</th>
                        <th style="width: 40%;">Sub-Kriteria</th>
                        <th style="width: 30%;" class="text-end">Bobot Global</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($semuaSub as $s)
                    <tr>
                        <td class="text-dim">{{ $s->kriteria->nama_kriteria }}</td>
                        <td class="fw-bold">{{ $s->nama_sub }}</td>
                        <td class="text-end fw-bold text-accent" style="font-family: monospace; font-size: 16px;">
                            {{ number_format($s->user_weight ?? 0, 4) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <form action="{{ route('ahp.process') }}" method="POST" id="ahpForm">
        @csrf

        {{-- 1. Perbandingan Kriteria Utama --}}
        <div class="group-card group-card-input" data-group="utama">
            <div class="card-header-custom">
                <span class="group-title">1. Perbandingan Kriteria Utama</span>
                <span id="cr-utama" class="cr-badge cr-safe">Checking...</span>
            </div>
            
            <div class="card-body-wrapper p-3">
                <!-- CONTAINER PENYAMA SUB-KRITERIA -->
                <div class="sub-parent-container mb-2">
                    <div class="sub-parent-header p-3 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <h6 class="mb-0 fw-bold text-white" style="font-size: 14px;">
                                Matriks Perbandingan: <span class="text-accent">Antar Kriteria Utama</span>
                            </h6>
                        </div>
                    </div>

                    <div class="sub-parent-body p-3">
                        @foreach($pairsUtama as $p)
                        <div class="comparison-row py-3 {{ !$loop->last ? 'border-bottom border-secondary border-opacity-10' : '' }}">
                            <div class="criteria-label label-right fw-bold text-white-50">{{ $p['name_a'] }}</div>
                            
                            <div class="slider-wrapper" style="flex: 2; display: flex; flex-direction: column; align-items: center; gap: 8px;">
                                <span class="slider-label text-accent fw-bold" id="label-{{ $p['id_a'] }}-{{ $p['id_b'] }}" style="font-size: 13px; text-align: center;">
                                    1 - Sama Penting (Seimbang)
                                </span>

                                <input type="range" min="-8" max="8" value="0" class="ahp-trackbar" 
                                    data-target="#real-input-{{ $p['id_a'] }}-{{ $p['id_b'] }}" 
                                    data-label="#label-{{ $p['id_a'] }}-{{ $p['id_b'] }}" 
                                    style="width: 100%; accent-color: #38bdf8;">

                                <input type="hidden" name="ratio[utama][{{ $p['id_a'] }}][{{ $p['id_b'] }}]" 
                                    id="real-input-{{ $p['id_a'] }}-{{ $p['id_b'] }}" 
                                    class="ahp-input" value="1">
                            </div>
                            
                            <div class="criteria-label fw-bold text-white">{{ $p['name_b'] }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        @foreach($groups as $g)
        <div class="group-card group-card-input" data-group="{{ $g['id'] }}">
            <div class="card-header-custom">
                <span class="group-title">{{ $g['label'] }}</span>
                <span id="cr-{{ $g['id'] }}" class="cr-badge cr-safe">Checking...</span>
            </div>

            <div class="card-body-wrapper p-3">
                {{-- Kelompokkan baris perbandingan berdasarkan nama sub-kriteria kiri (name_a) --}}
                @php
                $groupedPairs = collect($g['pairs'])->groupBy('name_a');
                $groupIndex = 1;
                @endphp

                @foreach($groupedPairs as $parentName => $pairs)
                <!-- CONTAINER UTAMA UNTUK 1 SUB-KRITERIA PUSAT (Misal: Ukuran File) -->
                <div class="sub-parent-container mb-4">
                    <!-- Header Container Utama Sub-Kriteria -->
                    <div class="sub-parent-header p-3 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <h6 class="mb-0 fw-bold text-white" style="font-size: 14px;">
                                Perbandingan: <span class="text-accent">{{ $parentName }}</span>
                            </h6>
                        </div>
                    </div>

                    <!-- Isi Container: Baris-Baris Pasangannya -->
                    <div class="sub-parent-body p-3">
                        @foreach($pairs as $index => $p)
                        <div class="comparison-row py-3 {{ !$loop->last ? 'border-bottom border-secondary border-opacity-10' : '' }}">
                            <!-- SISI KIRI: Sub-Kriteria Utama -->
                            <div class="criteria-label label-right fw-bold text-white-50">{{ $p['name_a'] }}</div>

                            <!-- SLIDER TRACKBAR -->
                            <div class="slider-wrapper" style="flex: 2; display: flex; flex-direction: column; align-items: center; gap: 8px;">
                                <span class="slider-label text-accent fw-bold" id="label-{{ $g['id'] }}-{{ $p['id_a'] }}-{{ $p['id_b'] }}" style="font-size: 13px; text-align: center;">
                                    1 - Sama Penting (Seimbang)
                                </span>

                                <input type="range" min="-8" max="8" value="0"
                                    class="ahp-trackbar"
                                    data-target="#real-input-{{ $g['id'] }}-{{ $p['id_a'] }}-{{ $p['id_b'] }}"
                                    data-label="#label-{{ $g['id'] }}-{{ $p['id_a'] }}-{{ $p['id_b'] }}"
                                    style="width: 100%; accent-color: #38bdf8;">

                                <input type="hidden"
                                    name="ratio[{{ $g['id'] }}][{{ $p['id_a'] }}][{{ $p['id_b'] }}]"
                                    id="real-input-{{ $g['id'] }}-{{ $p['id_a'] }}-{{ $p['id_b'] }}"
                                    class="ahp-input"
                                    value="1">
                            </div>

                            <!-- SISI KANAN: Sub-Kriteria Pembanding -->
                            <div class="criteria-label fw-bold text-white">{{ $p['name_b'] }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @php $groupIndex++; @endphp
                @endforeach

            </div>
        </div>
        @endforeach

        <div class="footer-action">
            <div style="font-size: 13px; color: #94a3b8;">
                <i class="bi bi-info-circle text-accent me-2"></i>
                Status: <span id="final-status" class="fw-bold">Validating...</span>
            </div>
            <button type="submit" class="btn-detail px-5 py-2" id="btnSimpan">
                SIMPAN PEMBOBOTAN <i class="bi bi-send-check ms-2"></i>
            </button>
        </div>
    </form>
    @endif
</div>

{{-- MODAL COMPONENT (POP-UP PETUNJUK LENGKAP SKALA SAATY) --}}
<div class="modal fade" id="instructionModal" tabindex="-1" aria-labelledby="instructionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered"> {{-- Diubah ke modal-xl agar muat 2 kolom besar --}}
        <div class="modal-content modal-content-custom">
            <div class="modal-header border-bottom border-secondary border-opacity-25 p-4">
                <h5 class="modal-title text-white fw-bold" id="instructionModalLabel">
                    <i class="bi bi-info-circle-fill text-accent me-2"></i> Petunjuk Pengisian Perbandingan Berpasangan (AHP)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-white">
                <p class="text-dim small mb-4">
                    Fitur ini digunakan untuk menentukan bobot prioritas kriteria secara objektif. Anda diminta untuk membandingkan tingkat kepentingan antara <strong>Kriteria A (Kiri)</strong> dan <strong>Kriteria B (Kanan)</strong> menggunakan skala preferensi Saaty berikut:
                </p>

                <div class="row g-4 small mb-4">
                    {{-- KOLOM KIRI: Kriteria A Lebih Penting --}}
                    <div class="col-md-6">
                        <div class="p-2 mb-3 rounded border border-info border-opacity-25 bg-info bg-opacity-10 text-info fw-bold">
                            <i class="bi bi-arrow-left-circle-fill me-1"></i> Jika KRITERIA A (KIRI) Lebih Penting dari Kriteria B:
                        </div>

                        <div class="p-2 rounded mb-2 border border-secondary border-opacity-25" style="background: rgba(255,255,255,0.02)">
                            <strong class="text-accent">Nilai 1:</strong> Kedua kriteria <span class="text-white">Sama Pentingnya</span>.
                        </div>
                        <div class="p-2 rounded mb-2 border border-secondary border-opacity-25" style="background: rgba(255,255,255,0.02)">
                            <strong class="text-accent">Nilai 3:</strong> Kriteria A <span class="text-white">Sedikit Lebih Penting</span> dari Kriteria B.
                        </div>
                        <div class="p-2 rounded mb-2 border border-secondary border-opacity-25" style="background: rgba(255,255,255,0.02)">
                            <strong class="text-accent">Nilai 5:</strong> Kriteria A <span class="text-white">Lebih Penting</span> dari Kriteria B.
                        </div>
                        <div class="p-2 rounded mb-2 border border-secondary border-opacity-25" style="background: rgba(255,255,255,0.02)">
                            <strong class="text-accent">Nilai 7:</strong> Kriteria A <span class="text-white">Sangat Lebih Penting</span> dari Kriteria B.
                        </div>
                        <div class="p-2 rounded mb-2 border border-secondary border-opacity-25" style="background: rgba(255,255,255,0.02)">
                            <strong class="text-accent">Nilai 9:</strong> Kriteria A <span class="text-white">Mutlak Lebih Penting</span> dari Kriteria B.
                        </div>
                    </div>

                    {{-- KOLOM KANAN: Kriteria B Lebih Penting --}}
                    <div class="col-md-6">
                        <div class="p-2 mb-3 rounded border border-primary border-opacity-25 bg-primary bg-opacity-10 text-accent fw-bold">
                            <i class="bi bi-arrow-right-circle-fill me-1"></i> Jika KRITERIA B (KANAN) Lebih Penting dari Kriteria A:
                        </div>

                        <div class="p-2 rounded mb-2 border border-secondary border-opacity-25" style="background: rgba(255,255,255,0.02)">
                            <strong class="text-accent">Nilai 1:</strong> Kedua kriteria <span class="text-white">Sama Pentingnya</span>.
                        </div>
                        <div class="p-2 rounded mb-2 border border-secondary border-opacity-25" style="background: rgba(255,255,255,0.02)">
                            <strong class="text-accent">Nilai 1/3:</strong> Kriteria B <span class="text-white">Sedikit Lebih Penting</span> dari Kriteria A.
                        </div>
                        <div class="p-2 rounded mb-2 border border-secondary border-opacity-25" style="background: rgba(255,255,255,0.02)">
                            <strong class="text-accent">Nilai 1/5:</strong> Kriteria B <span class="text-white">Lebih Penting</span> dari Kriteria A.
                        </div>
                        <div class="p-2 rounded mb-2 border border-secondary border-opacity-25" style="background: rgba(255,255,255,0.02)">
                            <strong class="text-accent">Nilai 1/7:</strong> Kriteria B <span class="text-white">Sangat Lebih Penting</span> dari Kriteria A.
                        </div>
                        <div class="p-2 rounded mb-2 border border-secondary border-opacity-25" style="background: rgba(255,255,255,0.02)">
                            <strong class="text-accent">Nilai 1/9:</strong> Kriteria B <span class="text-white">Mutlak Lebih Penting</span> dari Kriteria A.
                        </div>
                    </div>
                </div>

                {{-- Nilai Antara --}}
                <div class="p-2 rounded mb-4 border border-secondary border-opacity-25 text-dim small" style="background: rgba(255,255,255,0.01)">
                    <i class="bi bi-shuffle me-2"></i> <strong>Nilai 2, 4, 6, 8 (dan kebalikannya 1/2, 1/4, 1/6, 1/8):</strong> Merupakan nilai antara/kompromi ketika dua penilaian yang berdekatan membutuhkan titik tengah.
                </div>

                <div class="p-3 rounded bg-warning bg-opacity-10 border border-warning border-opacity-25 text-warning small">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <strong>Catatan Konsistensi:</strong> Pastikan penilaian Anda logis dan konsisten untuk menjaga nilai <em>Consistency Ratio (CR)</em> tetap di bawah <strong>10% (0.1)</strong> agar hasil pembobotan dinyatakan valid oleh sistem.
                </div>
            </div>
            <div class="modal-footer border-top border-secondary border-opacity-25 p-3">
                <button type="button" class="btn-back" data-bs-dismiss="modal">PAHAM & TUTUP</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        const ahpMapping = {
            "-8": {
                value: "9",
                text: "9 - Mutlak Lebih Penting (Kiri)"
            },
            "-7": {
                value: "8",
                text: "8 - Antara Sangat Penting & Mutlak Penting (Kiri)"
            },
            "-6": {
                value: "7",
                text: "7 - Sangat Lebih Penting (Kiri)"
            },
            "-5": {
                value: "6",
                text: "6 - Antara Lebih Penting & Sangat Penting (Kiri)"
            },
            "-4": {
                value: "5",
                text: "5 - Lebih Penting (Kiri)"
            },
            "-3": {
                value: "4",
                text: "4 - Antara Sedikit Lebih Penting & Lebih Penting (Kiri)"
            },
            "-2": {
                value: "3",
                text: "3 - Sedikit Lebih Penting (Kiri)"
            },
            "-1": {
                value: "2",
                text: "2 - Antara Sama Penting & Sedikit Lebih Penting (Kiri)"
            },

            "0": {
                value: "1",
                text: "1 - Sama Penting (Seimbang)"
            },

            "1": {
                value: "0.5",
                text: "1/2 - Antara Sama Penting & Sedikit Lebih Penting (Kanan)"
            },
            "2": {
                value: "0.3333",
                text: "1/3 - Sedikit Lebih Penting (Kanan)"
            },
            "3": {
                value: "0.25",
                text: "1/4 - Antara Sedikit Lebih Penting & Lebih Penting (Kanan)"
            },
            "4": {
                value: "0.2",
                text: "1/5 - Lebih Penting (Kanan)"
            },
            "5": {
                value: "0.1667",
                text: "1/6 - Antara Lebih Penting & Sangat Penting (Kanan)"
            },
            "6": {
                value: "0.1429",
                text: "1/7 - Sangat Lebih Penting (Kanan)"
            },
            "7": {
                value: "0.125",
                text: "1/8 - Antara Sangat Lebih Penting & Mutlak (Kanan)"
            },
            "8": {
                value: "0.1111",
                text: "1/9 - Mutlak Lebih Penting (Kanan)"
            }
        };

        $(document).on('input', '.ahp-trackbar', function() {
            let sliderVal = $(this).val();
            let targetHiddenInput = $($(this).data('target'));
            let labelElement = $($(this).data('label'));

            targetHiddenInput.val(ahpMapping[sliderVal].value);
            labelElement.text(ahpMapping[sliderVal].text);
        });

        $(document).on('change', '.ahp-trackbar', function() {
            checkCR($(this).closest('.group-card-input'));
        });

        function checkCR(card) {
            let groupId = card.data('group');
            let badge = $('#cr-' + groupId);
            let formData = card.find('.ahp-input').serialize();
            formData += "&group_id=" + groupId + "&_token={{ csrf_token() }}";

            $.ajax({
                url: "{{ route('ahp.check') }}",
                type: "POST",
                data: formData,
                success: function(res) {
                    let crValue = parseFloat(res.cr);
                    badge.text('CR: ' + crValue.toFixed(4));

                    if (res.is_consistent) {
                        badge.removeClass('cr-danger').addClass('cr-safe');
                    } else {
                        badge.removeClass('cr-safe').addClass('cr-danger');
                    }
                    updateSubmitButton();
                },
                error: function() {
                    badge.text('CR Error').addClass('cr-danger');
                }
            });
        }

        function updateSubmitButton() {
            let allValid = true;
            $('.cr-badge').each(function() {
                if ($(this).hasClass('cr-danger') || $(this).text().includes('Check')) {
                    allValid = false;
                }
            });

            const btn = $('#btnSimpan');
            const status = $('#final-status');

            if (allValid) {
                btn.prop('disabled', false).css('opacity', '1').css('cursor', 'pointer');
                status.text('KONSISTEN (Siap Simpan)').css('color', '#34d399');
            } else {
                btn.prop('disabled', true).css('opacity', '0.5').css('cursor', 'not-allowed');
                status.text('TIDAK KONSISTEN (Perbaiki)').css('color', '#f87171');
            }
        }

        if ($('#ahpForm').length) {
            $('.group-card-input').each(function() {
                checkCR($(this));
            });
        }
        $('#ahpForm').on('submit', function(e) {
            e.preventDefault();
            let btn = $('#btnSimpan');

            Swal.fire({
                title: 'Sedang Memproses...',
                text: 'Sistem sedang menghitung bobot akhir dan menyimpan data.',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-2"></i> Menyimpan...');

            $.ajax({
                url: $(this).attr('action'),
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Bobot AHP telah diperbarui di sistem D-CISION.',
                        showConfirmButton: false,
                        timer: 2000,
                        background: '#1e293b',
                        color: '#fff'
                    }).then(() => {
                        window.location.href = "{{ route('ahp.form') }}";
                    });
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('SIMPAN PEMBOBOTAN <i class="bi bi-send-check ms-2"></i>');
                    let msg = xhr.responseJSON ? xhr.responseJSON.error : "Terjadi kesalahan sistem.";
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Menyimpan',
                        text: msg,
                        confirmButtonColor: '#38bdf8',
                        background: '#1e293b',
                        color: '#fff'
                    });
                }
            });
        });
    });
</script>
@endsection