@extends('layouts.app')

@section('content')
@push('scripts')
<style>
    .bg-soft-success { background-color: rgba(25, 135, 84, 0.1); color: #198754; }
    .bg-soft-danger { background-color: rgba(220, 53, 69, 0.1); color: #dc3545; }
    .bg-soft-warning { background-color: rgba(255, 193, 7, 0.1); color: #856404; }
    .bg-soft-info { background-color: rgba(13, 202, 240, 0.1); color: #0dcaf0; }
    .bg-soft-primary { background-color: rgba(13, 110, 253, 0.1); color: #0d6efd; }
    
    .avatar-circle {
        width: 40px; height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }
    
    .table-hover tbody tr {
        transition: background-color 0.2s ease, box-shadow 0.2s ease;
    }
    
    .table-hover tbody tr:hover {
        background-color: #f1f3f5; 
        box-shadow: inset 4px 0 0 #0d6efd; 
        z-index: 1;
        position: relative;
    }
</style>
@endpush

<div class="container-fluid px-4">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
        <div class="mb-3 mb-md-0">
            <h3 class="fw-bold text-dark">
                <i class="fas fa-file-invoice-dollar text-primary me-2"></i>
                Laporan Transaksi {!! $title_add ? '<span class="text-muted fw-light">| ' . $title_add . '</span>' : '' !!}
            </h3>
            <p class="text-muted mb-0">Rekapitulasi data keuangan dan riwayat aktivitas.</p>
        </div>
        <div class="d-flex gap-2">
            <div class="btn-group shadow-sm">
                <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary {{ $active_tab == 'all' ? 'active' : '' }}">Semua</a>
                <a href="{{ route('laporan.index', ['kategori' => 'simpanan']) }}" class="btn btn-outline-secondary {{ $active_tab == 'simpanan' ? 'active' : '' }}">Simpanan</a>
                <a href="{{ route('laporan.index', ['kategori' => 'pinjaman']) }}" class="btn btn-outline-secondary {{ $active_tab == 'pinjaman' ? 'active' : '' }}">Pinjaman</a>
            </div>
            
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary shadow-sm fw-bold">
                <i class="fas fa-plus me-1"></i> Baru
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="py-3 ps-4 text-secondary text-uppercase small fw-bold" width="5%">No</th>
                            <th class="py-3 text-secondary text-uppercase small fw-bold" width="15%">Tanggal</th>
                            <th class="py-3 text-secondary text-uppercase small fw-bold" width="25%">Anggota</th>
                            <th class="py-3 text-secondary text-uppercase small fw-bold" width="15%">Jenis</th>
                            <th class="py-3 text-end text-secondary text-uppercase small fw-bold" width="15%">Nominal</th>
                            <th class="py-3 text-center text-secondary text-uppercase small fw-bold" width="10%">Status</th>
                            <th class="py-3 text-center text-secondary text-uppercase small fw-bold" width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $row)
                        <tr>
                            <td class="ps-4 text-muted">
                                {{ $loop->iteration + $transactions->firstItem() - 1 }}
                            </td>
                            
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded p-2 me-2 text-secondary">
                                        <i class="far fa-calendar-alt"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ date('d M Y', strtotime($row->trans_date)) }}</div>
                                        <div class="small text-muted" style="font-size: 0.75rem;">ID: #{{ str_pad($row->id, 6, '0', STR_PAD_LEFT) }}</div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($row->member->name) }}&background=random&color=fff&size=40" class="avatar-circle me-3 shadow-sm" alt="Avatar">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $row->member->name }}</div>
                                        <div class="small text-muted">ID: {{ $row->member_id }}</div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                @if($row->type == 'saving_in') <span class="badge bg-soft-success border border-success rounded-pill px-3"><i class="fas fa-arrow-down me-1"></i> Simpanan</span>
                                @elseif($row->type == 'loan_out') <span class="badge bg-soft-warning border border-warning rounded-pill px-3"><i class="fas fa-hand-holding-usd me-1"></i> Pinjaman</span>
                                @elseif($row->type == 'loan_pay') <span class="badge bg-soft-info border border-info rounded-pill px-3"><i class="fas fa-check-double me-1"></i> Bayar Hutang</span>
                                @elseif($row->type == 'saving_out') <span class="badge bg-soft-danger border border-danger rounded-pill px-3"><i class="fas fa-arrow-up me-1"></i> Penarikan</span>
                                @elseif($row->type == 'expense') <span class="badge bg-secondary rounded-pill px-3">Pengeluaran</span>
                                @else <span class="badge bg-secondary">{{ $row->type }}</span>
                                @endif

                                @if(!empty($row->description))
                                    <div class="small text-muted mt-1 text-truncate" style="max-width: 150px;">
                                        <i class="fas fa-comment-dots me-1"></i> {{ $row->description }}
                                    </div>
                                @endif
                            </td>

                            <td class="text-end">
                                <span class="fw-bold text-dark" style="font-size: 1.05rem;">
                                    Rp {{ number_format($row->amount, 0, ',', '.') }}
                                </span>
                            </td>

                            <td class="text-center">
                                @if($row->status == 'approved')
                                    <i class="fas fa-check-circle text-success fa-lg" title="Approved (Disetujui)"></i>
                                @elseif($row->status == 'pending')
                                    <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Pending</span>
                                @elseif($row->status == 'rejected')
                                    <span class="badge bg-danger"><i class="fas fa-times me-1"></i> Ditolak</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle shadow-sm" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v text-secondary"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                                        <li><h6 class="dropdown-header">Menu Aksi</h6></li>
                                        <li>
                                            <a class="dropdown-item" href="#">
                                                <i class="fas fa-edit text-warning me-2"></i> Edit Data
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('transaksi.destroy', $row->id) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE') <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Yakin ingin menghapus transaksi ini secara permanen?');">
                                                        <i class="fas fa-trash-alt me-2"></i> Hapus Data
                                                        </button>
                                                        </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center justify-content-center text-muted opacity-50">
                                    <i class="fas fa-file-invoice fa-3x mb-3"></i>
                                    <h6 class="fw-bold">Belum ada data transaksi</h6>
                                    <a href="{{ route('transaksi.create') }}" class="btn btn-sm btn-outline-primary mt-3">Input Transaksi Sekarang</a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="card-footer bg-white py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <div class="text-muted small mb-2 mb-md-0">
                    Halaman <strong>{{ $transactions->currentPage() }}</strong> dari <strong>{{ $transactions->lastPage() }}</strong> 
                    (Total: {{ number_format($transactions->total()) }} Data)
                </div>
                
                <div>
                    {{ $transactions->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>

    </div>
</div>
@endsection