@extends('layouts.app')

@section('title', 'Kelola Sub-Kriteria')

@section('content')
<style>
    .admin-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 20px;
        overflow: hidden;
    }

    .table-admin {
        width: 100%;
        border-collapse: collapse;
    }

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
        border-bottom: 1px solid rgba(255, 255, 255, 0.03);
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
        color: var(--navy-dark);
    }

    /* --- PERBAIKAN STYLING MODAL & INPUT --- */
    .modal-content {
        background: #1e293b; /* Navy Mid Solid */
        border: 1px solid var(--border);
        color: #fff;
        border-radius: 20px;
    }

    .form-control-admin {
        background: rgba(0, 0, 0, 0.3) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: #fff !important;
        border-radius: 10px;
        padding: 12px;
    }

    /* Agar tulisan 'Contoh' terlihat jelas */
    .form-control-admin::placeholder {
        color: rgba(255, 255, 255, 0.4) !important;
        font-size: 13px;
    }

    .form-control-admin:focus {
        background: rgba(0, 0, 0, 0.4) !important;
        color: #fff !important;
        border-color: var(--accent) !important;
        box-shadow: 0 0 0 0.25rem rgba(56, 189, 248, 0.1) !important;
        outline: none;
    }

    /* Perbaikan Dropdown agar opsi teks terbaca putih */
    select.form-control-admin option {
        background-color: #1e293b;
        color: #fff;
    }

    .kriteria-badge {
        font-size: 11px;
        padding: 5px 10px;
        background: rgba(56, 189, 248, 0.1);
        color: var(--accent);
        border: 1px solid rgba(56, 189, 248, 0.2);
        border-radius: 8px;
        font-weight: 600;
        display: inline-block;
    }

    .text-dim { color: #94a3b8; }
</style>

<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-white">Data Sub-Kriteria</h2>
        <p class="text-dim">Kelola detail parameter penilaian untuk setiap kriteria utama.</p>
    </div>
    <button class="btn-add" data-bs-toggle="modal" data-bs-target="#addSubModal">
        <i class="bi bi-plus-circle-fill me-2"></i> Tambah Sub-Kriteria
    </button>
</div>

@if(session('success'))
<div class="alert alert-success border-0 bg-success bg-opacity-10 text-success mb-4 d-flex align-items-center" style="border-radius: 15px;">
    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
</div>
@endif

<div class="admin-card">
    <div class="table-responsive">
        <table class="table-admin">
            <thead>
                <tr>
                    <th width="80" class="text-center">No</th>
                    <th width="300">Kriteria Induk</th>
                    <th>Nama Sub-Kriteria</th>
                    <th width="150" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subKriterias as $sub)
                <tr>
                    <td class="text-center text-dim">{{ $loop->iteration }}</td>
                    <td>
                        <span class="kriteria-badge">
                            {{ $sub->nama_induk ?? 'N/A' }}
                        </span>
                    </td>
                    <td class="fw-bold text-white">{{ $sub->nama_sub }}</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-warning border-0" data-bs-toggle="modal" data-bs-target="#editSubModal{{ $sub->id }}">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        
                        <form action="{{ route('subkriteria.destroy', $sub->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Hapus sub-kriteria ini?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>

                {{-- MODAL EDIT SUB-KRITERIA --}}
                <div class="modal fade" id="editSubModal{{ $sub->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content shadow-lg">
                            <form action="{{ route('subkriteria.update', $sub->id) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-header border-bottom border-white border-opacity-10">
                                    <h5 class="modal-title fw-bold">Edit Sub-Kriteria</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4 text-start">
                                    <div class="mb-4">
                                        <label class="form-label small fw-bold text-dim d-block mb-2">Pilih Kriteria Induk</label>
                                        <select name="kriteria_id" class="form-select form-control-admin" required>
                                            @foreach($kriterias as $krit)
                                                <option value="{{ $krit->id }}" {{ $sub->kriteria_id == $krit->id ? 'selected' : '' }}>
                                                    {{ $krit->nama_kriteria }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small fw-bold text-dim d-block mb-2">Nama Sub-Kriteria</label>
                                        <input type="text" name="nama_sub" class="form-control form-control-admin" value="{{ $sub->nama_sub }}" required>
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
                    <td colspan="4" class="text-center py-5 text-dim">
                        <i class="bi bi-folder-x fs-2 d-block mb-2"></i>
                        Belum ada data sub-kriteria.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL TAMBAH SUB-KRITERIA --}}
<div class="modal fade" id="addSubModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <form action="{{ route('subkriteria.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom border-white border-opacity-10">
                    <h5 class="modal-title fw-bold">Tambah Sub-Kriteria Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-dim d-block mb-2">Pilih Kriteria Induk</label>
                        <select name="kriteria_id" class="form-select form-control-admin" required>
                            <option value="" hidden>-- Pilih Kriteria --</option>
                            @foreach($kriterias as $krit)
                                <option value="{{ $krit->id }}">{{ $krit->nama_kriteria }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dim d-block mb-2">Nama Sub-Kriteria</label>
                        <input type="text" name="nama_sub" class="form-control form-control-admin" placeholder="Contoh: Fitur Biometrik" required>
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