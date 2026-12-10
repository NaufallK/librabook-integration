@extends('layouts.admin')

@section('title', 'Perpindahan Rak - LibraBook')
@section('breadcrumb', 'Perpindahan Rak')
@section('page-title', 'Perpindahan Rak Buku')
@section('page-description', 'Kelola lokasi penyimpanan dan riwayat perpindahan buku.')

@section('content')

{{-- Notifikasi --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger" role="alert">
        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle me-2"></i>Periksa kembali data berikut:</div>
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Ringkasan --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3 fs-4 lh-1">
                    <i class="bi bi-book"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Buku Terdaftar</div>
                    <h3 class="fw-bold mb-0">{{ $books->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="rounded-3 bg-success bg-opacity-10 text-success p-3 fs-4 lh-1">
                    <i class="bi bi-arrow-left-right"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Riwayat Perpindahan</div>
                    <h3 class="fw-bold mb-0">{{ $transfers->total() }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Form Perpindahan --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="card-title mb-1 fw-semibold">Form Perpindahan Buku</h5>
        <p class="text-muted small mb-0">Pilih buku dan tentukan lokasi rak yang baru.</p>
    </div>

    <div class="card-body p-4">
        <form action="{{ route('book-transfers.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="book_id" class="form-label fw-medium">Pilih Buku <span class="text-danger">*</span></label>
                    <select name="book_id" id="book_id" required class="form-select">
                        <option value="">-- Pilih Buku --</option>
                        @foreach($books as $book)
                            <option
                                value="{{ $book->id }}"
                                data-shelf="{{ $book->shelf->code ?? '-' }}"
                                {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                {{ $book->title }} ({{ $book->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-medium">Lokasi Rak Saat Ini</label>
                    <div id="current-shelf" class="form-control bg-light text-muted">
                        Pilih buku terlebih dahulu.
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="to_shelf_id" class="form-label fw-medium">Pindahkan Ke Rak <span class="text-danger">*</span></label>
                    <select name="to_shelf_id" id="to_shelf_id" required class="form-select">
                        <option value="">-- Pilih Rak Tujuan --</option>
                        @foreach($shelves as $shelf)
                            <option
                                value="{{ $shelf->id }}"
                                {{ old('to_shelf_id') == $shelf->id ? 'selected' : '' }}>
                                {{ $shelf->code }} - {{ $shelf->location }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="notes" class="form-label fw-medium">Catatan (Opsional)</label>
                    <textarea name="notes"
                              id="notes"
                              rows="2"
                              maxlength="500"
                              placeholder="Contoh: Penataan ulang koleksi buku."
                              class="form-control">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit"
                        onclick="return confirm('Apakah Anda yakin ingin memindahkan buku ini?')"
                        class="btn btn-primary px-4">
                    <i class="bi bi-arrow-left-right me-2"></i>Proses Perpindahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Riwayat Perpindahan --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="card-title mb-1 fw-semibold">Riwayat Perpindahan Buku</h5>
        <p class="text-muted small mb-0">Catatan seluruh perpindahan lokasi buku.</p>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Tanggal</th>
                    <th>Buku</th>
                    <th>Rak Asal</th>
                    <th>Rak Tujuan</th>
                    <th>Petugas</th>
                    <th class="pe-4">Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transfers as $transfer)
                    <tr>
                        <td class="ps-4 text-nowrap">
                            {{ $transfer->transferred_at->format('d/m/Y H:i') }}
                        </td>
                        <td>
                            <div class="fw-medium">{{ $transfer->book->title ?? '-' }}</div>
                            <small class="text-muted">{{ $transfer->book->code ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-secondary-subtle text-secondary border">
                                {{ $transfer->fromShelf->code ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                {{ $transfer->toShelf->code ?? '-' }}
                            </span>
                        </td>
                        <td>{{ $transfer->officer->name ?? '-' }}</td>
                        <td class="pe-4">{{ $transfer->notes ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            Belum ada riwayat perpindahan buku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($transfers->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $transfers->links() }}
        </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const bookSelect = document.getElementById('book_id');
        const currentShelf = document.getElementById('current-shelf');

        function updateCurrentShelf() {
            const selected = bookSelect.options[bookSelect.selectedIndex];

            if (!selected || !selected.value) {
                currentShelf.textContent = 'Pilih buku terlebih dahulu.';
                return;
            }

            currentShelf.textContent = 'Rak saat ini: ' + selected.dataset.shelf;
        }

        bookSelect.addEventListener('change', updateCurrentShelf);
        updateCurrentShelf();
    });
</script>

@endsection
