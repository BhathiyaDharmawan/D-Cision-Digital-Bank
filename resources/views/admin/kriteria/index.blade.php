@extends('layouts.app')

@section('title', 'Kelola Kriteria')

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

    /* --- PERBAIKAN STYLING INPUT & PLACEHOLDER --- */
    .modal-content {
        background: #1e293b; /* Navy Mid Solid agar teks terbaca jelas */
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

    /* Styling khusus agar Placeholder terlihat (Abu-abu terang) */
    .form-control-admin::placeholder {
        color: rgba(255, 255, 255, 0.4) !important;
        font-size: 13px;
    }

    .form-control-admin:focus {
        background: rgba(0,0,0,0.4) !important;
        color: #fff !important;
        border-color: var(--accent) !important;
        box-shadow: 0 0 0 0.25rem rgba(56, 189, 248, 0.1) !important;
        outline: none;
    }

    .text-dim { color: #94a3b8; }
    .badge-kode {
        background: rgba(56, 189, 248, 0.1);
        color: var(--accent);
        border: 1px solid rgba(56, 189, 248, 0.2);
        padding: 5px 10px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 12px;
    }
</style>

<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-white">Data Kriteria</h2>
        <p class="text-dim">Kelola parameter utama penilaian bank digital Anda.</p>
    </div>
    <button class="btn-add" data-bs-toggle="modal" data-bs-target="#addKriteriaModal">
        <i class="bi bi-plus-lg me-2"></i> Tambah Kriteria
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success mb-4 d-flex align-items-center" style="border-radius: 12px;">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    </div>
@endif

<div class="admin-card shadow-lg">
    <div class="table-responsive">
        <table class="table-admin">
            <thead>
                <tr>
                    <th width="80" class="text-center">No</th>
                    <th width="150">Kode</th>
                    <th>Nama Kriteria</th>
                    <th width="200" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kriterias as $k)
                <tr>
                    <td class="text-center text-dim">{{ $loop->iteration }}</td>
                    <td>
                        <span class="badge-kode">
                            {{ $k->kode_kriteria ?? 'C'.$loop->iteration }}
                        </span>
                    </td>
                    <td class="fw-bold text-white">{{ $k->nama_kriteria }}</td>
                    <td class="text-center">
                        {{-- Tombol Edit dengan ID unik --}}
                        <button class="btn btn-sm btn-outline-warning border-0" data-bs-toggle="modal" data-bs-target="#editKriteria{{ $k->id }}">
                            <i class="bi bi-pencil-square"></i>
                        </button>

                        <form action="{{ route('kriteria.destroy', $k->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Hapus kriteria ini?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>

                {{-- MODAL EDIT KRITERIA --}}
                <div class="modal fade" id="editKriteria{{ $k->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <form action="{{ route('kriteria.update', $k->id) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-header border-bottom border-white border-opacity-10">
                                    <h5 class="modal-title fw-bold">Edit Kriteria</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4 text-start">
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-dim mb-2">Kode Kriteria</label>
                                        <input type="text" name="kode_kriteria" class="form-control form-control-admin" value="{{ $k->kode_kriteria }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-dim mb-2">Nama Kriteria</label>
                                        <input type="text" name="nama_kriteria" class="form-control form-control-admin" value="{{ $k->nama_kriteria }}" required>
                                    </div>
                                </div>
                                <div class="modal-footer border-top border-white border-opacity-10">
                                    <button type="button" class="btn btn-link text-white text-decoration-none" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn-add px-4">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                @empty
                <tr>
                    <td colspan="4" class="text-center py-5 text-dim">Belum ada data kriteria.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL TAMBAH KRITERIA --}}
<div class="modal fade" id="addKriteriaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <form action="{{ route('kriteria.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom border-white border-opacity-10">
                    <h5 class="modal-title fw-bold">Tambah Kriteria Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dim mb-2 d-block">Kode Kriteria</label>
                        <input type="text" name="kode_kriteria" class="form-control form-control-admin" placeholder="Ketik kode (Contoh: C1)" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dim mb-2 d-block">Nama Kriteria</label>
                        <input type="text" name="nama_kriteria" class="form-control form-control-admin" placeholder="Ketik nama kriteria (Contoh: Keamanan)" required autofocus>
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