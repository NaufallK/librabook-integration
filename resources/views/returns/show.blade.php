@extends('layouts.admin')

@section('title', 'Detail Pengembalian - LibraBook')
@section('breadcrumb', 'Pengembalian Buku / Detail')
@section('page-title', 'Detail Pengembalian')
@section('page-description', 'Periksa detail peminjaman dan proses pengembalian buku anggota.')

@section('content')

@php
    $totalBooks = $loan->details->sum('quantity');

    $returnedBooks = $loan->details->sum(
        fn($detail) => $detail->returnRecords->sum('quantity')
    );

    $remainingBooks = $totalBooks - $returnedBooks;

    $lateDays = $loan->due_date->lt(today())
        ? (int) $loan->due_date->diffInDays(today())
        : 0;
@endphp

{{-- Error Validasi --}}
@if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali data pengembalian:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Informasi Peminjaman --}}
<div class="card shadow-sm mb-4">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

            <div>
                <h5 class="fw-bold text-navy mb-1">
                    Informasi Peminjaman
                </h5>

                <p class="text-muted mb-0">
                    Nomor: {{ $loan->loan_number }}
                </p>
            </div>

            <span class="badge bg-primary fs-6">
                Dipinjam
            </span>

        </div>

        <hr>

        <div class="row g-3">

            <div class="col-md-4">
                <small class="text-muted">Nama Anggota</small>
                <p class="fw-semibold mb-0">
                    {{ $loan->user->name ?? '-' }}
                </p>
            </div>

            <div class="col-md-4">
                <small class="text-muted">Tanggal Peminjaman</small>
                <p class="fw-semibold mb-0">
                    {{ $loan->loan_date->format('d/m/Y') }}
                </p>
            </div>

            <div class="col-md-4">
                <small class="text-muted">Tanggal Jatuh Tempo</small>
                <p class="fw-semibold mb-0">
                    {{ $loan->due_date->format('d/m/Y') }}
                </p>
            </div>

        </div>

    </div>
</div>

{{-- Ringkasan Buku --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Total Buku</p>
                <h3 class="fw-bold text-navy mb-0">
                    {{ $totalBooks }}
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Sudah Dikembalikan</p>
                <h3 class="fw-bold text-success mb-0">
                    {{ $returnedBooks }}
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Sisa Buku</p>
                <h3 class="fw-bold text-warning mb-0">
                    {{ $remainingBooks }}
                </h3>
            </div>
        </div>
    </div>

</div>

{{-- Form Pengembalian --}}
<form action="{{ route('returns.store', $loan) }}" method="POST">

    @csrf

    <div class="card shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold text-navy mb-1">
                Daftar Buku yang Dipinjam
            </h5>

            <small class="text-muted">
                Masukkan jumlah buku yang dikembalikan.
                Isi 0 jika buku belum dikembalikan.
            </small>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="px-3">Judul Buku</th>
                            <th>Jumlah Pinjam</th>
                            <th>Sudah Kembali</th>
                            <th>Sisa</th>
                            <th>Dikembalikan Sekarang</th>
                            <th>Estimasi Denda</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($loan->details as $detail)

                            @php
                                $alreadyReturned = $detail->returnRecords->sum('quantity');

                                $remaining = $detail->quantity - $alreadyReturned;

                                $oldQuantity = (int) old(
                                    'quantities.' . $detail->id,
                                    0
                                );
                            @endphp

                            <tr>

                                <td class="px-3">
                                    <span class="fw-semibold">
                                        {{ $detail->book->title ?? '-' }}
                                    </span>

                                    <br>

                                    <small class="text-muted">
                                        {{ $detail->book->code ?? '-' }}
                                    </small>
                                </td>

                                <td>
                                    {{ $detail->quantity }}
                                </td>

                                <td class="text-success fw-semibold">
                                    {{ $alreadyReturned }}
                                </td>

                                <td class="text-warning fw-semibold">
                                    {{ $remaining }}
                                </td>

                                <td>

                                    <input
                                        type="number"
                                        name="quantities[{{ $detail->id }}]"
                                        value="{{ $oldQuantity }}"
                                        min="0"
                                        max="{{ $remaining }}"
                                        data-late-days="{{ $lateDays }}"
                                        class="form-control form-control-sm return-quantity"
                                        style="width: 110px;"
                                        {{ $remaining === 0 ? 'disabled' : '' }}
                                    >

                                </td>

                                <td class="fw-semibold text-navy">

                                    <span class="fine-preview">
                                        Rp {{ number_format(
                                            $oldQuantity * $lateDays * 1000,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </span>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        {{-- Informasi Denda --}}
        <div class="card-body bg-light border-top">

            <h6 class="fw-bold text-navy">
                <i class="bi bi-info-circle me-1"></i>
                Ketentuan Denda
            </h6>

            <p class="text-muted mb-1">
                Rp1.000 per eksemplar buku per hari keterlambatan.
            </p>

            <p class="text-muted mb-3">
                Keterlambatan saat ini:
                <strong>{{ $lateDays }} hari</strong>
            </p>

            <div class="d-flex justify-content-between align-items-center border-top pt-3">

                <span class="fw-bold text-navy">
                    Estimasi Total Denda
                </span>

                <span id="total-fine" class="fw-bold fs-5 text-navy">
                    Rp 0
                </span>

            </div>

        </div>

        {{-- Catatan --}}
        <div class="card-body border-top">

            <label class="form-label fw-semibold">
                Catatan Pengembalian (Opsional)
            </label>

            <textarea
                name="notes"
                rows="3"
                maxlength="500"
                class="form-control"
                placeholder="Contoh: Buku dalam kondisi baik."
            >{{ old('notes') }}</textarea>

        </div>

        {{-- Tombol --}}
        <div class="card-footer bg-white d-flex justify-content-end gap-2">

            <a href="{{ route('returns.index') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>

            <button
                type="submit"
                class="btn btn-navy"
                onclick="return confirm('Simpan transaksi pengembalian buku ini?')">

                <i class="bi bi-check-circle me-1"></i>
                Simpan Pengembalian

            </button>

        </div>

    </div>

</form>

@endsection

@section('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputs = document.querySelectorAll('.return-quantity');
    const totalFineElement = document.getElementById('total-fine');

    function formatRupiah(number) {
        return 'Rp ' + number.toLocaleString('id-ID');
    }

    function updateFine() {

        let totalFine = 0;

        inputs.forEach(function (input) {

            const quantity = Math.max(
                0,
                parseInt(input.value) || 0
            );

            const max = parseInt(input.max) || 0;

            const lateDays = parseInt(input.dataset.lateDays) || 0;

            const fine = quantity * lateDays * 1000;

            const preview = input.closest('tr')
                .querySelector('.fine-preview');

            if (preview) {
                preview.textContent = formatRupiah(fine);
            }

            totalFine += fine;

        });

        totalFineElement.textContent = formatRupiah(totalFine);

    }

    inputs.forEach(function (input) {

        input.addEventListener('input', function () {

            const max = parseInt(this.max) || 0;
            const value = parseInt(this.value) || 0;

            if (value > max) {
                this.value = max;
            }

            if (value < 0) {
                this.value = 0;
            }

            updateFine();

        });

    });

    updateFine();

});
</script>

@endsection
