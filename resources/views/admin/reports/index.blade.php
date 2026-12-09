@extends('layouts.admin')

@section('title', 'Laporan - LibraBook')
@section('breadcrumb', 'Laporan')
@section('page-title', 'Laporan Perpustakaan')
@section('page-description', 'Rekap peminjaman, pengembalian, dan statistik bulanan.')

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="GET" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label for="start_date" class="form-label">Mulai</label>
                        <input type="date" id="start_date" name="start_date" class="form-control" value="{{ optional($startDate)->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="end_date" class="form-label">Sampai</label>
                        <input type="date" id="end_date" name="end_date" class="form-control" value="{{ optional($endDate)->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status Peminjaman</label>
                        <select id="status" name="status" class="form-select">
                            <option value="">Semua status</option>
                            @foreach(['diajukan', 'disetujui', 'ditolak', 'dipinjam', 'dikembalikan'] as $option)
                                <option value="{{ $option }}" @selected($status === $option)>{{ ucfirst($option) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button class="btn btn-primary" type="submit"><i class="bi bi-filter me-1"></i>Filter</button>
                        <a class="btn btn-outline-secondary" href="{{ route('reports.index') }}">Reset</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Rekap Bulanan</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Bulan</th><th>Transaksi</th><th>Eksemplar</th><th>Denda</th></tr></thead>
                    <tbody>
                    @forelse($monthly as $row)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($row->month)->translatedFormat('F Y') }}</td>
                            <td>{{ $row->transaction_count }}</td>
                            <td>{{ $row->borrowed_quantity }}</td>
                            <td>Rp {{ number_format($row->total_fines, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Riwayat Pengembalian</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Buku</th><th>Jumlah</th><th>Denda</th></tr></thead>
                    <tbody>
                    @forelse($returns as $return)
                        <tr>
                            <td><div class="fw-semibold">{{ $return->title }}</div><small class="text-muted">{{ $return->loan_number }}</small></td>
                            <td>{{ $return->quantity }}</td>
                            <td>Rp {{ number_format($return->fine_amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">Belum ada data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Daftar Peminjaman</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Nomor</th><th>Peminjam</th><th>Tanggal</th><th>Jumlah</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($loans as $loan)
                        <tr><td>{{ $loan->loan_number }}</td><td>{{ $loan->member_name }}</td><td>{{ $loan->loan_date }}</td><td>{{ $loan->total_quantity }}</td><td><span class="badge text-bg-secondary">{{ ucfirst($loan->status) }}</span></td></tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">{{ $loans->links() }}</div>
        </div>
    </div>
</div>
@endsection
