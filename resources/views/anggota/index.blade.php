@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
        <div class="mb-3 mb-md-0">
            <h3 class="fw-bold text-dark"><i class="fas fa-users text-primary me-2"></i> Master Data Anggota</h3>
            <p class="text-muted mb-0">Kelola data nasabah dan informasi keanggotaan.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('anggota.create') }}" class="btn btn-primary shadow-sm fw-bold">
                <i class="fas fa-user-plus me-2"></i> Tambah Anggota
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="fas fa-arrow-left"></i>
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body py-3">
            <form action="{{ route('anggota.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="q" class="form-control border-start-0 ps-0" placeholder="Cari nama atau ID anggota..." value="{{ request('q') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-dark w-100">Cari</button>
                </div>
                @if(request('q'))
                    <div class="col-md-2">
                        <a href="{{ route('anggota.index') }}" class="btn btn-light border w-100 text-muted">Reset</a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3" width="10%">ID</th>
                            <th class="py-3" width="30%">Nama Anggota</th>
                            <th class="py-3" width="20%">Kontak</th>
                            <th class="py-3" width="15%">Status</th>
                            <th class="py-3" width="15%">Bergabung</th>
                            <th class="py-3 text-center" width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $row)
                        <tr>
                            <td class="ps-4">
                                <span class="badge bg-light text-dark border font-monospace">
                                    #{{ str_pad($row->id, 4, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($row->name) }}&background=random&color=fff&size=40" class="rounded-circle me-3" width="40" height="40" alt="Avatar">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $row->name }}</div>
                                        @if(!empty($row->username))
                                            <small class="text-success"><i class="fas fa-user-check me-1"></i>Akses Login Aktif</small>
                                        @else
                                            <small class="text-muted">Belum ada akun</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="text-muted small">
                                    <i class="fas fa-phone me-2"></i> {{ $row->phone ?? '-' }}
                                </div>
                            </td>
                            <td>
                                @if ($row->status == 'Active')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3">
                                        <i class="fas fa-check-circle me-1"></i> Aktif
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary rounded-pill px-3">
                                        <i class="fas fa-ban me-1"></i> Non-Aktif
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="text-muted small">
                                    {{ date('d M Y', strtotime($row->joined_date)) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('anggota.show', $row->id) }}" class="btn btn-sm btn-outline-primary shadow-sm" title="Lihat Detail">
                                    <i class="fas fa-eye me-1"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center justify-content-center text-muted opacity-50">
                                    <i class="fas fa-users-slash fa-3x mb-3"></i>
                                    <h6 class="fw-bold">Data tidak ditemukan</h6>
                                    <small>Coba kata kunci lain atau tambahkan anggota baru.</small>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="card-footer bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Menampilkan <strong>{{ $members->firstItem() ?? 0 }}</strong> sampai <strong>{{ $members->lastItem() ?? 0 }}</strong> dari <strong>{{ $members->total() }}</strong> data anggota.
                </small>
                <div>
                    {{ $members->appends(['q' => request('q')])->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection