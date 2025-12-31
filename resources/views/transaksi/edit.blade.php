@extends('layouts.app')

@section('content')
@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Custom Styling for Select2 to match Bootstrap 5 */
    .select2-container .select2-selection--single {
        height: 38px !important;
        border: 1px solid #ced4da !important;
        border-radius: 0.375rem !important;
    }
    .select2-selection__rendered {
        line-height: 36px !important;
        padding-left: 12px !important;
    }
    .select2-selection__arrow {
        height: 36px !important;
    }
</style>
@endpush

<div class="container-fluid px-4">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
        <div class="mb-3 mb-md-0">
            <h3 class="fw-bold text-dark"><i class="fas fa-edit text-warning me-2"></i> Edit Data Transaksi</h3>
            <p class="text-muted mb-0">Ubah detail atau status transaksi ID #{{ $transaction->id }}.</p>
        </div>
        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom border-light">
                    <h5 class="mb-0 fw-bold text-dark">Formulir Perubahan</h5>
                </div>
                <div class="card-body p-4">
                    
                    <form action="{{ route('transaksi.update', $transaction->id) }}" method="POST">
                        @csrf
                        @method('PUT') <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small text-muted fw-bold text-uppercase">Nama Anggota</label>
                                <select name="member_id" class="form-select select2-member" required>
                                    @foreach($members as $member)
                                        <option value="{{ $member->id }}" {{ $transaction->member_id == $member->id ? 'selected' : '' }}>
                                            {{ $member->name }} (ID: {{ $member->id }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label small text-muted fw-bold text-uppercase">Tanggal Transaksi</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="far fa-calendar-alt"></i></span>
                                    <input type="date" name="trans_date" class="form-control" value="{{ $transaction->trans_date }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small text-muted fw-bold text-uppercase">Jenis Transaksi</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-list-ul"></i></span>
                                    <select name="type" class="form-select" required>
                                        <optgroup label="Simpanan">
                                            <option value="saving_in" {{ $transaction->type == 'saving_in' ? 'selected' : '' }}>📥 Simpanan Masuk</option>
                                            <option value="saving_out" {{ $transaction->type == 'saving_out' ? 'selected' : '' }}>📤 Penarikan Tunai</option>
                                        </optgroup>
                                        <optgroup label="Pinjaman">
                                            <option value="loan_out" {{ $transaction->type == 'loan_out' ? 'selected' : '' }}>💰 Pencairan Pinjaman</option>
                                            <option value="loan_pay" {{ $transaction->type == 'loan_pay' ? 'selected' : '' }}>🧾 Bayar Angsuran</option>
                                        </optgroup>
                                        <optgroup label="Lainnya">
                                            <option value="expense" {{ $transaction->type == 'expense' ? 'selected' : '' }}>⚙️ Pengeluaran Operasional</option>
                                        </optgroup>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small text-muted fw-bold text-uppercase">Status Persetujuan</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-check-circle"></i></span>
                                    <select name="status" class="form-select fw-bold" required>
                                        <option value="pending" class="text-warning" {{ $transaction->status == 'pending' ? 'selected' : '' }}>⏳ Pending (Menunggu)</option>
                                        <option value="approved" class="text-success" {{ $transaction->status == 'approved' ? 'selected' : '' }}>✅ Approved (Disetujui)</option>
                                        <option value="rejected" class="text-danger" {{ $transaction->status == 'rejected' ? 'selected' : '' }}>❌ Rejected (Ditolak)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-muted fw-bold text-uppercase">Nominal (Rp)</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light fw-bold text-dark">Rp</span>
                                <input type="number" name="amount" class="form-control fw-bold text-primary" value="{{ $transaction->amount }}" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small text-muted fw-bold text-uppercase">Keterangan / Catatan</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Contoh: Setoran tunai bulan Januari...">{{ $transaction->description }}</textarea>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('laporan.index') }}" class="btn btn-light border text-muted px-4 py-2">Batal</a>
                            <button type="submit" class="btn btn-warning px-4 py-2 fw-bold text-dark shadow-sm">
                                <i class="fas fa-save me-2"></i> Update Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2-member').select2({
            placeholder: "Pilih Anggota...",
            allowClear: true,
            width: '100%' 
        });
    });
</script>
@endpush
@endsection