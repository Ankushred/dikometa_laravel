@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 mt-3">
        <div class="mb-3 mb-md-0">
            <h2 class="fw-bold text-dark"><i class="fas fa-tasks text-primary me-2"></i> Persetujuan Transaksi</h2>
            <p class="text-muted mb-0">Verifikasi permintaan transaksi dari anggota/staff.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 border-bottom border-light">
            <h6 class="mb-0 fw-bold text-primary">
                <i class="fas fa-clock me-2"></i> Menunggu Persetujuan
                @if($pendingTransactions->count() > 0)
                    <span class="badge bg-danger ms-2 rounded-pill">{{ $pendingTransactions->count() }} Request</span>
                @endif
            </h6>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3">Tanggal</th>
                            <th class="py-3">Anggota</th>
                            <th class="py-3">Jenis Transaksi</th>
                            <th class="py-3">Nominal</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingTransactions as $row)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <i class="far fa-calendar-alt text-muted me-2"></i>
                                    {{ date('d M Y', strtotime($row->trans_date)) }}
                                </div>
                            </td>
                            
                            <td>
                                <span class="fw-bold text-dark">{{ $row->member->name }}</span>
                            </td>

                            <td>
                                @if($row->type == 'saving_in')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-2 rounded-pill"><i class="fas fa-arrow-down me-1"></i> Simpanan Masuk</span>
                                @elseif($row->type == 'saving_out')
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-3 py-2 rounded-pill"><i class="fas fa-arrow-up me-1"></i> Penarikan</span>
                                @elseif($row->type == 'loan_out')
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning px-3 py-2 rounded-pill"><i class="fas fa-hand-holding-usd me-1"></i> Ajuan Pinjaman</span>
                                @elseif($row->type == 'loan_pay')
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary px-3 py-2 rounded-pill"><i class="fas fa-check-double me-1"></i> Bayar Hutang</span>
                                @else
                                    <span class="badge bg-secondary">{{ $row->type }}</span>
                                @endif
                            </td>

                            <td class="fw-bold text-dark">
                                Rp {{ number_format($row->amount, 0, ',', '.') }}
                            </td>

                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <form action="{{ route('admin.process', ['id' => $row->id, 'action' => 'ok']) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success px-3" onclick="return confirm('Setujui transaksi ini?')">
                                            <i class="fas fa-check me-1"></i> Terima
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.process', ['id' => $row->id, 'action' => 'no']) }}" method="POST" class="d-inline ms-1">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger px-3" onclick="return confirm('Tolak transaksi ini?')">
                                            <i class="fas fa-times me-1"></i> Tolak
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center justify-content-center text-muted">
                                    <div class="bg-light rounded-circle p-4 mb-3">
                                        <i class="fas fa-clipboard-check fa-3x text-success opacity-50"></i>
                                    </div>
                                    <h6 class="fw-bold">Tidak ada request pending</h6>
                                    <small>Semua transaksi telah diproses.</small>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection