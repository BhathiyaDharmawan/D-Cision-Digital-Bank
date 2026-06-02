@extends('layouts.app')

@section('title', 'Kelola Alternatif')

@section('content')
<style>
    .admin-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 20px;
        overflow: hidden;
    }
    
    .table-admin { width: 100%; border-collapse: collapse; }
    .table-admin th {
        background: rgba(56, 189, 248, 0.05);
        padding: 15px 20px;
        color: var(--accent);
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 1px;
        border-bottom: 1px solid var(--border);
    }
    
    .table-admin td {
        padding: 15px 20px;
        border-bottom: 1px solid rgba(255,255,255,0.03);
        font-size: 14px;
        color: var(--text-primary);
    }

    .btn-add {
        background: var(--accent);
        color: var(--navy-dark);
        font-weight: 700;
        border: none;
        padding: 10px 20px;
        border-radius: 12px;
        transition: 0.3s;
    }

    .btn-add:hover { 
        transform: translateY(-2px); 
        box-shadow: 0 5px 15px rgba(56, 189, 248, 0.3); 
    }

    /* Styling Modal & Input agar Placeholder Terlihat */
    .modal-content {
        background: #1e293b;
        border: 1px solid var(--border);
        color: #fff;
        border-radius: 20px;
    }

    .form-control-admin {
        background: rgba(0,0,0,0.3) !important;
        border: 1px solid rgba(255,255,255,0.1) !important;
        color: #fff !important; 
        border-radius: 10px;
        padding: 12px;
    }

    .form-control-admin::placeholder {
        color: rgba(255, 255, 255, 0.4) !important; /* Warna kontras untuk placeholder */
        font-size: 13px;
    }

    .form-control-admin:focus {
        border-color: var(--accent) !important;
        background: rgba(0,0,0,0.4) !important;
        box-shadow: none !important;
    }

    .text-dim { color: #94a3b8; }
</style>

<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-white">Data Alternatif</h2>
        <p class="text-dim">Kelola daftar Bank Digital yang akan dinilai dalam sistem.</p>
    </div>
    <button class="btn-add" data-bs-toggle="modal" data-bs-target="#addAlternatifModal">
        <i class="bi bi-bank me-2"></i> Tambah Bank
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success mb-4 d-flex align-items-center" style="border-radius: 12px;">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    </div>
@endif

<div class="admin-card">
    <div class="table-responsive">
        <table class="table-admin text-white">
            <thead>
                <tr>
                    <th width="80" class="text-center">No</th>
                    <th>Nama Bank Digital</th>
                    <th width="200" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($alternatifs as $alt)
                <tr>
                    <td class="text-center text-dim">{{ $loop->iteration }}</td>
                    <td class="fw-bold">{{ strtoupper($alt->nama_bank) }}</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-warning border-0" 
                                data-bs-toggle="modal" 
                                data-bs-target="#editAlternatifModal{{ $alt->id }}">
                            <i class="bi bi-pencil-square"></i>
                        </button>

                        <form action="{{ route('alternatif.destroy', $alt->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Hapus bank ini?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>

                <div class="modal fade" id="editAlternatifModal{{ $alt->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content shadow-lg">
                            <form action="{{ route('alternatif.update', $alt->id) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-header border-bottom border-white border-opacity-10">
                                    <h5 class="modal-title fw-bold">Edit Alternatif</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4 text-start">
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-dim mb-2">Nama Bank Digital</label>
                                        <input type="text" name="nama_bank" class="form-control form-control-admin" value="{{ $alt->nama_bank }}" required>
                                    </div>
                                </div>
                                <div class="modal-footer border-top border-white border-opacity-10">
                                    <button type="button" class="btn btn-link text-white text-decoration-none" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn-add px-4">Update Data</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                @empty
                <tr>
                    <td colspan="3" class="text-center py-5 text-dim">Belum ada data alternatif bank.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addAlternatifModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <form action="{{ route('alternatif.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom border-white border-opacity-10">
                    <h5 class="modal-title fw-bold">Tambah Bank Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dim mb-2 text-start d-block">Nama Bank Digital</label>
                        <input type="text" name="nama_bank" class="form-control form-control-admin" placeholder="Ketik nama bank (contoh: Blu by BCA)" required autofocus>
                    </div>
                </div>
                <div class="modal-footer border-top border-white border-opacity-10">
                    <button type="button" class="btn btn-link text-white text-decoration-none" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-add px-4">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection