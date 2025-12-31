@extends('layouts.app')

@section('content')
@push('scripts')
<style>
    .small-box {
        border-radius: 10px;
        position: relative;
        display: block;
        margin-bottom: 20px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.08);
        color: #fff;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .small-box:hover { transform: translateY(-5px); box-shadow: 0 10px 15px rgba(0, 0, 0, 0.15); }
    .small-box .inner { padding: 20px; z-index: 2; position: relative; }
    .small-box h3 { font-size: 2.2rem; font-weight: 700; margin: 0 0 10px 0; }
    .small-box p { font-size: 1rem; margin-bottom: 0; opacity: 0.9; }
    .small-box .icon { position: absolute; top: -10px; right: 15px; z-index: 0; font-size: 80px; color: rgba(0, 0, 0, 0.15); }
    .small-box-footer { background: rgba(0, 0, 0, 0.1); display: block; padding: 8px; text-align: center; color: rgba(255, 255, 255, 0.9); text-decoration: none; font-weight: 600; }
    .small-box-footer:hover { color: #fff; background: rgba(0, 0, 0, 0.2); }

    /* Colors */
    .bg-orange { background: linear-gradient(45deg, #ffc107, #ffca2c); }
    .bg-green  { background: linear-gradient(45deg, #28a745, #20c997); }
    .bg-purple { background: linear-gradient(45deg, #6f42c1, #e83e8c); }
    .bg-blue   { background: linear-gradient(45deg, #007bff, #0056b3); }
    .bg-red    { background: linear-gradient(45deg, #dc3545, #c82333); }
    .bg-cyan   { background: linear-gradient(45deg, #17a2b8, #38c1d2); }
</style>
@endpush

<div class="container-fluid px-3 px-lg-4 py-4">

    {{-- 1. PENDING NOTIFICATION --}}
    @if($pending_count > 0)
    <div class="alert alert-warning border-start border-5 border-warning shadow-sm d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle fa-2x me-3 text-warning d-none d-md-block"></i>
            <div>
                <strong>Perhatian!</strong><br class="d-md-none"> Terdapat {{ $pending_count }} transaksi baru.
            </div>
        </div>
        <a href="{{ route('admin.approval') }}" class="btn btn-warning btn-sm text-dark fw-bold shadow-sm text-nowrap ms-2">
            Proses <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
    @endif

    {{-- 2. WELCOME CARD --}}
    <div class="card border-0 shadow-sm mb-4 bg-white">
        <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-center p-4">
            <div class="mb-3 mb-md-0">
                <h4 class="text-primary fw-bold">Selamat Datang, {{ Auth::user()->username }}!</h4>
                <p class="mb-0 text-muted">Ringkasan keuangan Koperasi DIKOMETA secara Real-time.</p>
            </div>
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary shadow-sm fw-bold">
                <i class="fas fa-plus-circle me-1"></i> Input Transaksi
            </a>
        </div>
    </div>

    {{-- 3. FINANCIAL STATS ROW --}}
    <div class="row g-3">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="small-box bg-orange">
                <div class="inner">
                    <h5>Pinjaman Kredit</h5>
                    <h3>{{ $total_loan_count }} <sup style="font-size: 20px">Trans.</sup></h3>
                    <p>Dana Keluar: Rp {{ number_format($loan_out_total, 0, ',', '.') }}</p>
                </div>
                <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
                <a href="{{ route('laporan.index', ['kategori' => 'pinjaman']) }}" class="small-box-footer">
                    Lihat Detail <i class="fas fa-arrow-circle-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="small-box bg-green">
                <div class="inner">
                    <h5>Simpanan Anggota</h5>
                    <h3>Rp {{ number_format($total_savings, 0, ',', '.') }}</h3>
                    <p>Saldo Bersih (Masuk - Keluar)</p>
                </div>
                <div class="icon"><i class="fas fa-wallet"></i></div>
                <a href="{{ route('laporan.index', ['kategori' => 'simpanan']) }}" class="small-box-footer">
                    Lihat Detail <i class="fas fa-arrow-circle-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="small-box bg-purple">
                <div class="inner">
                    <h5>Kas Koperasi</h5>
                    <h3>Rp {{ number_format($kas_balance, 0, ',', '.') }}</h3>
                    <p>Total Uang Tunai di Brankas</p>
                </div>
                <div class="icon"><i class="fas fa-vault"></i></div>
                <a href="{{ route('laporan.index', ['kategori' => 'kas']) }}" class="small-box-footer">
                    Lihat Detail <i class="fas fa-arrow-circle-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- 4. PEOPLE STATS ROW --}}
    <div class="row g-3 mt-1">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="small-box bg-blue">
                <div class="inner">
                    <h5>Data Anggota</h5>
                    <h3>{{ $total_members }} <sup style="font-size: 20px">Org</sup></h3>
                    <p>Anggota Status Aktif</p>
                </div>
                <div class="icon"><i class="fas fa-users"></i></div>
                <a href="{{ route('anggota.index') }}" class="small-box-footer">
                    Kelola Anggota <i class="fas fa-arrow-circle-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="small-box bg-red">
                <div class="inner">
                    <h5>Data Peminjam</h5>
                    <h3>{{ $total_borrowers }} <sup style="font-size: 20px">Org</sup></h3>
                    <p>Anggota dengan Pinjaman</p>
                </div>
                <div class="icon"><i class="fas fa-file-invoice-dollar"></i></div>
                <a href="{{ route('laporan.index', ['kategori' => 'pinjaman']) }}" class="small-box-footer">
                    Lihat Peminjam <i class="fas fa-arrow-circle-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="small-box bg-cyan">
                <div class="inner">
                    <h5>Data Pengguna</h5>
                    <h3>{{ $total_users }} <sup style="font-size: 20px">User</sup></h3>
                    <p>Admin System</p>
                </div>
                <div class="icon"><i class="fas fa-user-shield"></i></div>
                <a href="{{ route('users.index') }}" class="small-box-footer">
                    Lihat Semua User <i class="fas fa-arrow-circle-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

</div>
@endsection