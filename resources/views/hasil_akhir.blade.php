@extends('layouts.app')

@section('title', 'Analisis Perbandingan Metode')

@section('content')
<style>
    /* 1. Header & Typography - Konsisten dengan input_ahp */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 35px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--border);
    }

    .page-header p {
        color: var(--text-muted);
        font-size: 14px;
        margin-top: 5px;
    }

    /* 2. Tombol Ekspor Excel - Pojok Kanan Atas */
    .btn-excel {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: #107c41;
        color: #fff;
        border-radius: 12px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .btn-excel:hover {
        background: #158d4d;
        transform: translateY(-2px);
        color: #fff;
    }

    /* 3. Card & Table Styling - Menjaga Kerapian Matriks */
    .comparison-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 16px;
        margin-bottom: 24px;
        overflow: hidden;
    }

    .card-header-custom {
        padding: 16px 20px;
        background: rgba(255, 255, 255, 0.02);
        border-bottom: 1px solid var(--border);
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .table-custom {
        width: 100%;
        border-collapse: collapse;
        white-space: nowrap;
    }

    .table-custom th {
        background: rgba(56, 189, 248, 0.03);
        padding: 14px 15px;
        color: var(--accent);
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        text-align: center;
        border-bottom: 1px solid var(--border);
        cursor: pointer; /* Menandakan filter aktif */
    }

    .table-custom td {
        padding: 12px 15px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.03);
        font-size: 13px;
        vertical-align: middle;
    }

    .bank-name { font-weight: 700; color: #fff; min-width: 180px; }

    .pill-rank {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-weight: 800;
        font-size: 12px;
        min-width: 30px;
    }
    .topsis-pill { border: 1px solid var(--accent); color: var(--accent); background: rgba(56, 189, 248, 0.05); }
    .marcos-pill { border: 1px solid var(--accent-2); color: var(--accent-2); background: rgba(129, 140, 248, 0.05); }

    /* 4. Leaderboard Styles */
    .leaderboard-container { padding: 15px; display: flex; flex-direction: column; gap: 8px; }
    .top-item {
        display: flex;
        align-items: center;
        padding: 10px 15px;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 10px;
    }
    .rank-number {
        width: 28px; height: 28px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 12px; margin-right: 12px;
    }
    /* Warna Ranking yang Seragam untuk Semua Metode */
    .rank-1 { 
        background: #FFD700 !important; 
        color: #000 !important; 
        box-shadow: 0 0 15px rgba(255, 215, 0, 0.4); 
    }
    .rank-2 { 
        background: #C0C0C0 !important; 
        color: #000 !important; 
        box-shadow: 0 0 10px rgba(192, 192, 192, 0.3);
    }
    .rank-3 { 
        background: #CD7F32 !important; 
        color: #000 !important; 
        box-shadow: 0 0 10px rgba(205, 127, 50, 0.3);
    }
    .rank-other { 
        background: rgba(255, 255, 255, 0.1); 
        color: #fff; 
    }
</style>

<div class="page-header">
    <div class="header-text">
        <h2>Hasil Perangkingan</h2>
        <p>Evaluasi hasil akhir peringkat 17 Bank Digital Indonesia.</p>
    </div>
    <div class="header-action">
        <a href="{{ route('analisis.export') }}" class="btn-excel">
            <i class="bi bi-file-earmark-excel-fill"></i> EKSPOR EXCEL
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- TOP 5 TOPSIS --}}
    <div class="col-md-6">
        <div class="comparison-card">
            <div class="card-header-custom">
                <span class="fw-bold" style="color: var(--accent)"><i class="bi bi-trophy-fill me-2"></i> TOP 5 TOPSIS</span>
            </div>
            <div class="leaderboard-container">
                {{-- Gunakan values()->all() agar index dimulai dari 0 setelah disort --}}
                @foreach(collect($finalComparison)->sortBy('rank_topsis')->take(5)->values() as $index => $item)
                <div class="top-item">
                    <div class="rank-number {{ $index == 0 ? 'rank-1' : ($index == 1 ? 'rank-2' : ($index == 2 ? 'rank-3' : 'rank-other')) }}">
                        {{ $item['rank_topsis'] }}
                    </div>
                    <span class="fw-bold text-white small">{{ strtoupper($item['nama_bank']) }}</span>
                    <span class="ms-auto text-dim" style="font-family: monospace;">{{ number_format($item['skor_topsis'], 4) }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- TOP 5 MARCOS --}}
    <div class="col-md-6">
        <div class="comparison-card">
            <div class="card-header-custom">
                {{-- Gunakan warna accent yang sama jika ingin benar-benar identik, atau tetap accent-2 untuk pembeda judul saja --}}
                <span class="fw-bold" style="color: var(--accent)"><i class="bi bi-award-fill me-2"></i> TOP 5 MARCOS</span>
            </div>
            <div class="leaderboard-container">
                {{-- Pastikan ada ->values() agar $index terbaca 0, 1, 2, 3, 4 --}}
                @foreach(collect($finalComparison)->sortBy('rank_marcos')->take(5)->values() as $index => $item)
                <div class="top-item">
                    {{-- Logika class ini sekarang SAMA dengan TOPSIS --}}
                    <div class="rank-number {{ $index == 0 ? 'rank-1' : ($index == 1 ? 'rank-2' : ($index == 2 ? 'rank-3' : 'rank-other')) }}">
                        {{ $item['rank_marcos'] }}
                    </div>
                    <span class="fw-bold text-white small">{{ strtoupper($item['nama_bank']) }}</span>
                    <span class="ms-auto text-dim" style="font-family: monospace;">{{ number_format($item['skor_marcos'], 4) }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="comparison-card">
    <div class="card-header-custom">
        <span class="fw-bold text-white" style="font-weight: 400;font-size: 16px;font-family: 'Poppins', sans-serif;"> MATRIKS PERBANDINGAN LENGKAP</span>
    </div>
    <div class="table-responsive">
        <table class="table-custom" id="comparisonTable">
            <thead>
                <tr>
                    <th onclick="sortTable(0)" style="text-align: left;">Bank Digital <i class="bi bi-arrow-down-up ms-1 opacity-25"></i></th>
                    <th onclick="sortTable(1, 'float')" style="text-align: left;">Skor TOPSIS <i class="bi bi-arrow-down-up ms-1 opacity-25"></i></th>
                    <th onclick="sortTable(2, 'int')" style="text-align: left;">Rank TOPSIS <i class="bi bi-arrow-down-up ms-1 opacity-25"></i></th>
                    <th onclick="sortTable(3, 'float')" style="text-align: left;">Skor MARCOS <i class="bi bi-arrow-down-up ms-1 opacity-25"></i></th>
                    <th onclick="sortTable(4, 'int')" style="text-align: left;">Rank MARCOS <i class="bi bi-arrow-down-up ms-1 opacity-25"></i></th>
                    <th onclick="sortTable(5)" style="text-align: left;">Status <i class="bi bi-arrow-down-up ms-1 opacity-25"></i></th>
                </tr>
            </thead>
            <tbody>
                @foreach($finalComparison as $data)
                <tr>
                    <td class="bank-name">{{ $data['nama_bank'] }}</td>
                    <td class="text-center text-dim" style="font-family: monospace;">{{ number_format($data['skor_topsis'], 4) }}</td>
                    <td class="text-center" data-sort="{{ $data['rank_topsis'] }}">
                        <span class="pill-rank topsis-pill">{{ $data['rank_topsis'] }}</span>
                    </td>
                    <td class="text-center text-dim" style="font-family: monospace;">{{ number_format($data['skor_marcos'], 4) }}</td>
                    <td class="text-center" data-sort="{{ $data['rank_marcos'] }}">
                        <span class="pill-rank marcos-pill">{{ $data['rank_marcos'] }}</span>
                    </td>
                    <td class="text-center">
                        @if($data['selisih'] == 0)
                            <span class="text-success small fw-bold"><i class="bi bi-check-circle me-1"></i> Stabil</span>
                        @else
                            <span class="text-warning small fw-bold"><i class="bi bi-arrow-left-right me-1"></i> Berubah</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    function sortTable(n, type) {
        var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
        table = document.getElementById("comparisonTable");
        switching = true;
        dir = "asc"; 
        while (switching) {
            switching = false;
            rows = table.rows;
            for (i = 1; i < (rows.length - 1); i++) {
                shouldSwitch = false;
                x = rows[i].getElementsByTagName("TD")[n];
                y = rows[i + 1].getElementsByTagName("TD")[n];
                
                let xVal = x.getAttribute('data-sort') || x.innerText.toLowerCase();
                let yVal = y.getAttribute('data-sort') || y.innerText.toLowerCase();
                
                if (type === 'int' || type === 'float') {
                    xVal = parseFloat(xVal.replace(/[^0-9.-]+/g,""));
                    yVal = parseFloat(yVal.replace(/[^0-9.-]+/g,""));
                }
                
                if (dir == "asc") {
                    if (xVal > yVal) { shouldSwitch = true; break; }
                } else if (dir == "desc") {
                    if (xVal < yVal) { shouldSwitch = true; break; }
                }
            }
            if (shouldSwitch) {
                rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
                switching = true;
                switchcount ++;
            } else {
                if (switchcount == 0 && dir == "asc") {
                    dir = "desc";
                    switching = true;
                }
            }
        }
    }
</script>
@endsection