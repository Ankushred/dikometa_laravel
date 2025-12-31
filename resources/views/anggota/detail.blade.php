@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 pb-5">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 mt-3">
        <div class="mb-3 mb-md-0">
            <h3 class="fw-bold text-dark"><i class="fas fa-id-card text-primary me-2"></i> Profil Anggota</h3>
            <p class="text-muted mb-0">Kelola informasi, akun, dan riwayat transaksi.</p>
        </div>
        <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
            <i class="fas fa-info-circle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center mb-4">
        <div class="col-lg-5 col-md-8">
            <div class="card shadow border-0 h-100">
                <div class="card-body text-center p-4">
                    <div class="mb-3 position-relative d-inline-block">
                        <div class="p-1 rounded-circle border border-2 border-primary">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=0d6efd&color=fff&size=128" class="rounded-circle" alt="User">
                        </div>
                        <span class="position-absolute bottom-0 end-0 p-2 bg-{{ $member->status == 'Active' ? 'success' : 'danger' }} border border-white rounded-circle"></span>
                    </div>
                    
                    <h4 class="fw-bold mb-1">{{ $member->name }}</h4>
                    <p class="text-muted mb-3">ID: #{{ str_pad($member->id, 4, '0', STR_PAD_LEFT) }}</p>
                    
                    @if($member->status == 'Active')
                        <span class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-2 rounded-pill mb-4">
                            <i class="fas fa-check-circle me-1"></i> Status Aktif
                        </span>
                    @else
                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-3 py-2 rounded-pill mb-4">
                            <i class="fas fa-ban me-1"></i> Non-Aktif
                        </span>
                    @endif

                    <div class="card bg-light border-0 text-start p-3 mb-4 rounded-3">
                        <div class="mb-2">
                            <small class="text-muted fw-bold text-uppercase d-block mb-1">Nomor Telepon</small>
                            <div class="fw-medium text-dark"><i class="fas fa-phone text-primary me-2"></i> {{ $member->phone ?? '-' }}</div>
                        </div>
                        <hr class="my-2 text-secondary opacity-25">
                        <div class="mb-2">
                            <small class="text-muted fw-bold text-uppercase d-block mb-1">Alamat</small>
                            <div class="fw-medium text-dark"><i class="fas fa-map-marker-alt text-primary me-2"></i> {{ $member->address ?? '-' }}</div>
                        </div>
                        <hr class="my-2 text-secondary opacity-25">
                        <div>
                            <small class="text-muted fw-bold text-uppercase d-block mb-1">Bergabung Sejak</small>
                            <div class="fw-medium text-dark"><i class="fas fa-calendar-alt text-primary me-2"></i> {{ date('d F Y', strtotime($member->joined_date)) }}</div>
                        </div>
                    </div>

                    <div class="d-grid">
                        <form action="{{ route('anggota.toggle', $member->id) }}" method="POST">
                            @csrf
                            @if($member->status == 'Active')
                                <button type="submit" class="btn btn-outline-danger btn-sm py-2 w-100" onclick="return confirm('Yakin ingin menonaktifkan anggota ini?')">
                                    <i class="fas fa-user-slash me-2"></i> Non-aktifkan Akun
                                </button>
                            @else
                                <button type="submit" class="btn btn-outline-success btn-sm py-2 w-100" onclick="return confirm('Yakin ingin mengaktifkan kembali anggota ini?')">
                                    <i class="fas fa-user-check me-2"></i> Aktifkan Akun
                                </button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center mb-4">
        <div class="col-lg-5 col-md-8">
            @if(empty($member->username))
                <div class="card shadow-sm border-0 border-top border-4 border-warning">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-key text-warning me-2"></i> Setup Akses Login</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="alert alert-warning small mb-3">
                            <i class="fas fa-exclamation-triangle me-1"></i> Akun ini belum memiliki akses login sistem.
                        </div>
                        <form method="POST" action="{{ route('anggota.login.update', $member->id) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small text-muted fw-bold">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                                    <input type="text" name="username" class="form-control" placeholder="cth: budi123" required autocomplete="off">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted fw-bold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                                    <input type="text" name="password" class="form-control" placeholder="Min 6 karakter" required autocomplete="off">
                                </div>
                            </div>
                            <button class="btn btn-warning w-100 fw-bold text-dark shadow-sm">
                                <i class="fas fa-save me-1"></i> Simpan Akses
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="card shadow-sm border-0 border-top border-4 border-success">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle me-3">
                                <i class="fas fa-user-shield fa-2x"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Akses Login Aktif</h6>
                                <p class="text-muted mb-0 small">Username: <strong class="text-dark font-monospace">{{ $member->username }}</strong></p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="row justify-content-center mb-4">
        <div class="col-lg-8 col-md-10">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #198754, #20c997); color: white;">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 opacity-75 fw-bold">Total Simpanan</p>
                                <h3 class="fw-bold mb-0">Rp {{ number_format($total_savings, 0, ',', '.') }}</h3>
                            </div>
                            <i class="fas fa-wallet fa-3x opacity-25"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #ffc107, #ffca2c); color: #333;">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 opacity-75 fw-bold">Pinjaman Berjalan</p>
                                <h3 class="fw-bold mb-0">Rp {{ number_format($current_loan, 0, ',', '.') }}</h3>
                            </div>
                            <i class="fas fa-hand-holding-usd fa-3x opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-primary"><i class="fas fa-history me-2"></i> 5 Transaksi Terakhir</h6>
                    <a href="#" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 py-3">Tanggal</th>
                                    <th class="py-3">Jenis Transaksi</th>
                                    <th class="py-3 text-end">Nominal</th>
                                    <th class="py-3 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($history as $t)
                                <tr>
                                    <td class="ps-4 text-muted small fw-medium">
                                        {{ date('d/m/Y', strtotime($t->trans_date)) }}
                                    </td>
                                    <td>
                                        @if($t->type == 'saving_in') <span class="badge bg-success bg-opacity-10 text-success border border-success">Simpanan Masuk</span>
                                        @elseif($t->type == 'saving_out') <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Penarikan</span>
                                        @elseif($t->type == 'loan_out') <span class="badge bg-warning bg-opacity-10 text-warning border border-warning text-dark">Pinjaman Cair</span>
                                        @elseif($t->type == 'loan_pay') <span class="badge bg-info bg-opacity-10 text-info border border-info text-dark">Bayar Cicilan</span>
                                        @endif
                                    </td>
                                    <td class="fw-bold text-dark text-end font-monospace">
                                        Rp {{ number_format($t->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        @if($t->status == 'approved')
                                            <i class="fas fa-check-circle text-success" title="Approved"></i>
                                        @elseif($t->status == 'pending')
                                            <i class="fas fa-clock text-warning" title="Pending"></i>
                                        @else
                                            <i class="fas fa-times-circle text-danger" title="Rejected"></i>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center py-5 text-muted small">Belum ada riwayat transaksi.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection