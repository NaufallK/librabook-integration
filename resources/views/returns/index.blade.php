@extends('layouts.admin')

@section('title', 'Pengembalian Buku - LibraBook')
@section('breadcrumb', 'Pengembalian Buku')
@section('page-title', 'Pengembalian Buku')
@section('page-description', 'Kelola pengembalian buku dan pantau riwayat transaksi anggota.')

@section('content')

{{-- Notifikasi --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Ringkasan --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Peminjaman Aktif</p>
                        <h3 class="fw-bold text-navy mb-0">
                            {{ $loans->total() }}
                        </h3>
                    </div>
                    <i class="bi bi-journal-bookmark fs-1 text-primary"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Peminjaman Terlambat</p>
                        <h3 class="fw-bold text-warning mb-0">
                            {{ $lateLoansCount }}
                        </h3>
                    </div>
                    <i class="bi bi-clock-history fs-1 text-warning"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Riwayat Pengembalian</p>
                        <h3 class="fw-bold text-success mb-0">
                            {{ $returnRecords->total() }}
                        </h3>
                    </div>
                    <i class="bi bi-check-circle fs-1 text-success"></i>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Tab Navigasi --}}
@php
    $showHistory = request()->has('history_page');
@endphp

<ul class="nav nav-tabs mb-4" id="returnTabs" role="tablist">

    <li class="nav-item" role="presentation">
        <button
            class="nav-link {{ !$showHistory ? 'active' : '' }}"
            id="active-tab"
            data-bs-toggle="tab"
            data-bs-target="#active"
            type="button"
            role="tab">
            <i class="bi bi-journal-arrow-down me-1"></i>
            Pengembalian Aktif
            <span class="badge bg-primary ms-1">
                {{ $loans->total() }}
            </span>
        </button>
    </li>

    <li class="nav-item" role="presentation">
        <button
            class="nav-link {{ $showHistory ? 'active' : '' }}"
            id="history-tab"
            data-bs-toggle="tab"
            data-bs-target="#history"
            type="button"
            role="tab">
            <i class="bi bi-clock-history me-1"></i>
            Riwayat Pengembalian
            <span class="badge bg-secondary ms-1">
                {{ $returnRecords->total() }}
            </span>
        </button>
    </li>

</ul>

<div class="tab-content">

    {{-- TAB PEMINJAMAN AKTIF --}}
    <div
        class="tab-pane fade {{ !$showHistory ? 'show active' : '' }}"
        id="active"
        role="tabpanel">

        <div class="card shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold text-navy mb-1">
                    Daftar Peminjaman Aktif
                </h5>
                <small class="text-muted">
                    Pilih peminjaman untuk memproses pengembalian buku.
                </small>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="px-3">No.</th>
                                <th>Nomor Peminjaman</th>
                                <th>Anggota</th>
                                <th>Total Buku</th>
                                <th>Sisa Buku</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($loans as $index => $loan)

                                @php
                                    $totalBooks = $loan->details->sum('quantity');

                                    $returnedBooks = $loan->details->sum(
                                        fn($detail) => $detail->returnRecords->sum('quantity')
                                    );

                                    $remainingBooks = max(0, $totalBooks - $returnedBooks);

                                    $isLate = $loan->due_date->lt(today());
                                @endphp

                                <tr>

                                    <td class="px-3">
                                        {{ $loans->firstItem() + $index }}
                                    </td>

                                    <td>
                                        <span class="fw-semibold text-navy">
                                            {{ $loan->loan_number }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $loan->user->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $totalBooks }} buku
                                    </td>

                                    <td>
                                        <span class="fw-semibold">
                                            {{ $remainingBooks }} buku
                                        </span>
                                    </td>

                                    <td>
                                        {{ $loan->due_date->format('d/m/Y') }}
                                    </td>

                                    <td>
                                        @if($isLate)
                                            <span class="badge bg-warning text-dark">
                                                Terlambat
                                            </span>
                                        @else
                                            <span class="badge bg-primary">
                                                Dipinjam
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-center">

                                        @if($remainingBooks > 0)

                                            <a
                                                href="{{ route('returns.show', $loan) }}"
                                                class="btn btn-sm btn-navy">
                                                <i class="bi bi-arrow-return-left me-1"></i>
                                                Proses
                                            </a>

                                        @else

                                            <span class="badge bg-success">
                                                Sudah Kembali
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="bi bi-journal-x fs-1 text-muted"></i>
                                        <p class="text-muted mt-2 mb-0">
                                            Belum ada peminjaman aktif.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>
            </div>

            <div class="card-footer bg-white">
                {{ $loans->links('pagination::bootstrap-5') }}
            </div>

        </div>

    </div>

    {{-- TAB RIWAYAT --}}
    <div
        class="tab-pane fade {{ $showHistory ? 'show active' : '' }}"
        id="history"
        role="tabpanel">

        <div class="card shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold text-navy mb-1">
                    Riwayat Transaksi Pengembalian
                </h5>
                <small class="text-muted">
                    Daftar seluruh transaksi pengembalian buku.
                </small>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="px-3">No.</th>
                                <th>Nomor Peminjaman</th>
                                <th>Anggota</th>
                                <th>Judul Buku</th>
                                <th>Jumlah</th>
                                <th>Tanggal Kembali</th>
                                <th>Terlambat</th>
                                <th>Denda</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($returnRecords as $index => $record)

                                <tr>

                                    <td class="px-3">
                                        {{ $returnRecords->firstItem() + $index }}
                                    </td>

                                    <td class="fw-semibold text-navy">
                                        {{ $record->loanDetail?->loan?->loan_number ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $record->loanDetail?->loan?->user?->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $record->loanDetail?->book?->title ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $record->quantity }} buku
                                    </td>

                                    <td>
                                        {{ $record->returned_at?->format('d/m/Y H:i') ?? '-' }}
                                    </td>

                                    <td>
                                        @if($record->late_days > 0)
                                            <span class="badge bg-warning text-dark">
                                                {{ $record->late_days }} hari
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                Tepat waktu
                                            </span>
                                        @endif
                                    </td>

                                    <td class="fw-semibold">
                                        Rp {{ number_format($record->fine_amount, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ $record->officer?->name ?? '-' }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <i class="bi bi-clock-history fs-1 text-muted"></i>
                                        <p class="text-muted mt-2 mb-0">
                                            Belum ada riwayat pengembalian.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>
            </div>

            <div class="card-footer bg-white">
                {{ $returnRecords->links('pagination::bootstrap-5') }}
            </div>

        </div>

    </div>

</div>

@endsection
