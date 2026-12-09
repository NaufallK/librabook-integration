@extends('layouts.admin')

@section('title', 'Master Buku - LibraBook Admin')
@section('breadcrumb', 'Manajemen Buku / Data Buku')
@section('page-title', 'Master Buku')
@section('page-description', 'Kelola koleksi buku, informasi, dan ketersediaan stok perpustakaan.')

@section('styles')
<style>
    .book-page {
        color: #24334d;
    }

    .book-card {
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 14px;
        box-shadow: 0 3px 14px rgba(16, 46, 104, .04);
    }

    .book-card .card-body {
        padding: 22px;
    }

    .book-table {
        margin-bottom: 0;
        min-width: 900px;
    }

    .book-table thead th {
        background: #102E68;
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .3px;
        padding: 15px 14px;
        border: none;
        white-space: nowrap;
    }

    .book-table tbody td {
        padding: 15px 14px;
        font-size: 13px;
        color: #526078;
        border-color: #edf1f6;
        vertical-align: middle;
    }

    .book-table tbody tr:hover {
        background: #f7faff;
    }

    .book-code {
        color: #1760B5;
        background: #edf5ff;
        padding: 5px 9px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .book-title {
        color: #172b4d;
        font-weight: 600;
    }

    .stock-badge {
        display: inline-block;
        min-width: 36px;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
    }

    .stock-available {
        background: #e8f7ef;
        color: #198754;
    }

    .stock-empty {
        background: #fff0f0;
        color: #dc3545;
    }

    .btn-book-primary {
        background: #1760B5;
        color: #fff;
        border: 1px solid #1760B5;
        border-radius: 8px;
        padding: 9px 15px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-book-primary:hover {
        background: #102E68;
        border-color: #102E68;
        color: #fff;
    }

    .btn-book-outline {
        border: 1px solid #d8e2ef;
        color: #344968;
        background: #fff;
        border-radius: 8px;
        padding: 9px 15px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-book-outline:hover {
        background: #f3f7fc;
        color: #102E68;
    }

    .book-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 7px;
        text-decoration: none;
        border: none;
        font-size: 14px;
    }

    .action-detail {
        color: #1760B5;
        background: #edf5ff;
    }

    .action-edit {
        color: #b7791f;
        background: #fff7e6;
    }

    .action-delete {
        color: #dc3545;
        background: #fff0f0;
    }

    .book-action:hover {
        filter: brightness(.95);
    }

    .book-empty {
        padding: 45px 15px !important;
        color: #8290a5 !important;
    }

    .book-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .book-pagination .pagination {
        margin-bottom: 0;
    }

    .book-pagination .page-link {
        color: #1760B5;
        border-color: #e5ebf3;
        font-size: 13px;
    }

    .book-pagination .active > .page-link {
        background: #1760B5;
        border-color: #1760B5;
        color: #fff;
    }

    @media (max-width: 767px) {
        .book-card .card-body {
            padding: 14px;
        }

        .book-toolbar {
            align-items: stretch !important;
            flex-direction: column;
            gap: 12px;
        }

        .book-toolbar .d-flex {
            flex-direction: column;
        }

        .book-toolbar .btn {
            width: 100%;
        }

        .book-pagination nav {
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
<div class="book-page">

    {{-- Tombol halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4 book-toolbar">
        <div>
            <h5 class="fw-bold mb-1">Daftar Koleksi Buku</h5>
            <p class="text-muted small mb-0">
                Informasi seluruh buku yang tersedia di perpustakaan.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('handovers.index') }}" class="btn btn-book-outline">
                <i class="bi bi-arrow-left-right me-1"></i>
                Serah Terima
            </a>

            <a href="{{ route('books.create') }}" class="btn btn-book-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Buku
            </a>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success border-0 rounded-3 small">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 rounded-3 small">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- Tabel buku --}}
    <div class="book-card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-1">Data Buku</h6>
                    <small class="text-muted">Daftar koleksi buku perpustakaan</small>
                </div>

                <span class="badge rounded-pill px-3 py-2"
                      style="background:#edf5ff;color:#1760B5;">
                    <i class="bi bi-book me-1"></i>
                    Koleksi Buku
                </span>
            </div>

            <form method="GET" action="{{ route('books.index') }}" class="d-flex gap-2 mb-3">
                <input type="search" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Cari judul, penulis, kode, atau ISBN" aria-label="Cari buku">
                <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i></button>
            </form>

            <div class="table-responsive">
                <table class="table book-table align-middle">
                    <thead>
                        <tr>
                            <th>KODE</th>
                            <th>JUDUL BUKU</th>
                            <th>PENULIS</th>
                            <th>KATEGORI</th>
                            <th>RAK</th>
                            <th class="text-center">STOK TOTAL</th>
                            <th class="text-center">TERSEDIA</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($books as $book)
                            <tr>
                                <td>
                                    <span class="book-code">
                                        {{ $book->code }}
                                    </span>
                                </td>

                                <td>
                                    <span class="book-title">
                                        {{ $book->title }}
                                    </span>
                                </td>

                                <td>{{ $book->author }}</td>

                                <td>{{ $book->category->name ?? '-' }}</td>

                                <td>
                                    {{ $book->shelf->name ?? $book->shelf->code ?? '-' }}
                                </td>

                                <td class="text-center fw-semibold">
                                    {{ $book->stock_total }}
                                </td>

                                <td class="text-center">
                                    <span class="stock-badge {{ $book->stock_available > 0 ? 'stock-available' : 'stock-empty' }}">
                                        {{ $book->stock_available }}
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('books.show', $book) }}"
                                           class="book-action action-detail"
                                           title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('books.edit', $book) }}"
                                           class="book-action action-edit"
                                           title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('books.destroy', $book) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="book-action action-delete"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center book-empty">
                                    <i class="bi bi-journal-x fs-2 d-block mb-2"></i>
                                    Belum ada data buku.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="book-pagination mt-4">
        {{ $books->links('pagination::bootstrap-5') }}
    </div>

</div>
@endsection
