@extends('layouts.app')

@section('title', 'Dashboard Analisis')

@section('content')
<style>
    /* Styling khusus Dashboard agar sesuai gambar */
    .dashboard-header {
        margin-bottom: 30px;
    }

    .dashboard-header h2 {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        letter-spacing: -1px;
        font-size: 32px;
        margin-bottom: 5px;
    }

    .dashboard-header p {
        color: var(--text-dim);
        font-size: 14px;
    }

    /* Card Styling */
    .stat-card {
        background: rgba(30, 41, 59, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        padding: 24px;
        height: 100%;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        transition: transform 0.3s ease, border-color 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        border-color: rgba(56, 189, 248, 0.3);
        background: rgba(30, 41, 59, 0.6);
    }

    .stat-label {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: rgba(255, 255, 255, 0.3);
        margin-bottom: 15px;
        display: block;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 800;
        color: #fff;
        margin-bottom: 5px;
        display: block;
    }

    .stat-desc {
        font-size: 12px;
        color: var(--text-dim);
        margin-bottom: 0;
    }

    /* Icon Box */
    .icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    /* Specific Icon Colors */
    .icon-alt {
        color: #38bdf8;
        background: rgba(56, 189, 248, 0.1);
    }

    .icon-krit {
        color: #818cf8;
        background: rgba(129, 140, 248, 0.1);
    }

    .icon-sub {
        color: #34d399;
        background: rgba(52, 211, 153, 0.1);
    }

    .icon-metode {
        color: #fbbf24;
        background: rgba(251, 191, 36, 0.1);
    }
</style>

<div class="page-header">
    <div class="header-text">
        <h2>Dashboard Analisis</h2>
        <p>Ringkasan statistik dan performa sistem pendukung keputusan.</p>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <span class="stat-label">Jumlah Alternatif</span>
                <span class="stat-value">{{ $count_alternatif }}</span>
                <p class="stat-desc">Bank Digital Terdaftar</p>
            </div>
            <div class="icon-box icon-alt">
                <i class="bi bi-bank2"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <span class="stat-label">Jumlah Kriteria</span>
                <span class="stat-value">{{ $count_kriteria }}</span>
                <p class="stat-desc">UX, Performa, Keuangan</p>
            </div>
            <div class="icon-box icon-krit">
                <i class="bi bi-list-task"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <span class="stat-label">Jumlah Sub Kriteria</span>
                <span class="stat-value">{{ $count_sub }}</span>
                <p class="stat-desc">Total Parameter Penilaian</p>
            </div>
            <div class="icon-box icon-sub">
                <i class="bi bi-diagram-3"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <span class="stat-label">Jumlah Metode</span>
                <span class="stat-value">2</span>
                <p class="stat-desc">AHP-TOPSIS & AHP-MARCOS</p>
            </div>
            <div class="icon-box icon-metode">
                <i class="bi bi-layers"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <span class="stat-label">Akurasi Tertinggi</span>
                <span class="stat-value" style="font-size: 22px;">AHP-TOPSIS</span>
                <p class="stat-desc"><i class="bi bi-check2-circle me-1"></i> Akurasi 67.6%</p>
            </div>
            <div class="icon-box" style="color: #34d399; background: rgba(52, 211, 153, 0.1);">
                <i class="bi bi-patch-check"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <span class="stat-label">Sensitivitas Terendah</span>
                <span class="stat-value" style="font-size: 22px;">AHP-MARCOS</span>
                <p class="stat-desc">Stabil Terhadap Perubahan Bobot</p>
            </div>
            <div class="icon-box" style="color: #f87171; background: rgba(248, 113, 113, 0.1);">
                <i class="bi bi-lightning-charge"></i>
            </div>
        </div>
    </div>
</div>

@endsection