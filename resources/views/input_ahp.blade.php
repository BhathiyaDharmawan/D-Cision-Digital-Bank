@extends('layouts.app')

@section('content')
<style>
    /* Container Utama */
    .ahp-container {
        animation: fadeIn 0.5s ease;
        max-width: 1150px;
        margin: 0 auto;
        padding: 20px 15px;
    }

    /* Perbaikan Header: Judul Kiri, Tombol Kanan */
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

    /* Tombol Kembali & Detail */
    .btn-back,
    .btn-detail {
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

    /* CR Badge Dinamis */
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

    /* Form Rows */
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

    /* Sticky Footer */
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

    /* Tampilan Hasil Bobot (Ringkasan) */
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

    .text-dim {
        color: rgba(255, 255, 255, 0.5);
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

        <div class="header-action">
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
                        <i class="bi bi-database-check text-accent" style="font-size: 20px; color: #38bdf8;"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 text-white fw-bold" style="font-size: 14px;">Bobot Global Aktif</h6>
                        <small class="text-dim" style="font-size: 12px; color: #94a3b8;">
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
                    <i class="bi bi-exclamation-triangle text-danger" style="font-size: 20px; color: #f87171;"></i>
                </div>
                <div>
                    <h6 class="mb-0 text-white fw-bold" style="font-size: 14px;">Belum Ada Pembobotan Khusus</h6>
                    <small class="text-dim" style="font-size: 12px; color: #94a3b8;">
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
            <div class="row g-4 justify-content-center"> {{-- Centered Row --}}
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
        <div class="p-0 table-responsive"> {{-- p-0 agar tabel penuh ke pinggir card --}}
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
                        <td class="text-end fw-bold text-accent" style="font-family: monospace; font-size: 16px; color: #38bdf8;">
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

        <div class="group-card group-card-input" data-group="utama">
            <div class="card-header-custom">
                <span class="group-title">1. Perbandingan Kriteria Utama</span>
                <span id="cr-utama" class="cr-badge cr-safe">Checking...</span>
            </div>
            <div class="card-body-wrapper p-0">
                @foreach($pairsUtama as $p)
                <div class="comparison-row">
                    <div class="criteria-label label-right">{{ $p['name_a'] }}</div>
                    <div style="width: 250px;">
                        <select name="ratio[utama][{{ $p['id_a'] }}][{{ $p['id_b'] }}]" class="ahp-select ahp-input">
                            <option value="1">1 - Sama Penting</option>
                            <option value="3">3 - Sedikit Lebih</option>
                            <option value="0.333">1/3 - Sedikit Kurang</option>
                            <option value="5">5 - Lebih Penting</option>
                            <option value="0.2">1/5 - Kurang Penting</option>
                            <option value="7">7 - Sangat Penting</option>
                            <option value="0.143">1/7 - Sangat Kurang</option>
                            <option value="9">9 - Mutlak Penting</option>
                            <option value="0.111">1/9 - Mutlak Kurang</option>
                        </select>
                    </div>
                    <div class="criteria-label">{{ $p['name_b'] }}</div>
                </div>
                @endforeach
            </div>
        </div>

        @foreach($groups as $g)
        <div class="group-card group-card-input" data-group="{{ $g['id'] }}">
            <div class="card-header-custom">
                <span class="group-title">{{ $g['label'] }}</span>
                <span id="cr-{{ $g['id'] }}" class="cr-badge cr-safe">Checking...</span>
            </div>
            <div class="card-body-wrapper p-0">
                @foreach($g['pairs'] as $p)
                <div class="comparison-row">
                    <div class="criteria-label label-right">{{ $p['name_a'] }}</div>
                    <div style="width: 250px;">
                        <select name="ratio[{{ $g['id'] }}][{{ $p['id_a'] }}][{{ $p['id_b'] }}]" class="ahp-select ahp-input">
                            <option value="1">1</option>
                            <option value="3">3</option>
                            <option value="0.333">1/3</option>
                            <option value="5">5</option>
                            <option value="0.2">1/5</option>
                            <option value="7">7</option>
                            <option value="0.143">1/7</option>
                            <option value="9">9</option>
                            <option value="0.111">1/9</option>
                        </select>
                    </div>
                    <div class="criteria-label">{{ $p['name_b'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach

        <div class="footer-action">
            <div style="font-size: 13px; color: var(--text-dim);">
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



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        // Fungsi Hitung CR Dinamis
        function checkCR(card) {
            let groupId = card.data('group');
            let badge = $('#cr-' + groupId);

            // Ambil hanya data dari card yang sedang diubah
            let formData = card.find('select').serialize();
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

        // Mengaktifkan/Mematikan tombol simpan berdasarkan konsistensi semua grup
        function updateSubmitButton() {
            let allValid = true;
            $('.cr-badge').each(function() {
                // Jika ada badge yang merah atau masih status 'Check', set invalid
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

        // Trigger saat ganti dropdown
        $(document).on('change', '.ahp-input', function() {
            checkCR($(this).closest('.group-card-input'));
        });

        // Inisialisasi awal saat form baru dibuka
        if ($('#ahpForm').length) {
            $('.group-card-input').each(function() {
                checkCR($(this));
            });
        }

        // Handle Simpan via AJAX dengan Notifikasi SweetAlert2
        $('#ahpForm').on('submit', function(e) {
            e.preventDefault();
            let btn = $('#btnSimpan');
            
            // Tampilkan Loading State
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
                    // Notifikasi Sukses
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
                    
                    // Notifikasi Gagal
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