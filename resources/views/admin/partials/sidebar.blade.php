@php
    $isPetugas = auth()->user()->hasRole('petugas');
@endphp

<aside id="admin-sidebar" class="admin-sidebar">

    {{-- Logo --}}
    <div class="sidebar-brand p-4 border-bottom border-light border-opacity-25">
        <a href="{{ route('dashboard') }}"
           class="d-flex align-items-center gap-3 text-decoration-none text-white">

            <div class="sidebar-logo">
                <i class="bi bi-book-half"></i>
            </div>

            <div class="sidebar-label">
                <h5 class="fw-bold mb-0">LibraBook</h5>
                <small class="text-white-50">
                    {{ $isPetugas ? 'Admin Panel' : 'Member Area' }}
                </small>
            </div>
        </a>
    </div>

    {{-- Tombol collapse desktop --}}
    <div class="d-none d-lg-flex justify-content-start px-3 pt-3">
        <button type="button"
                class="btn sidebar-toggle-btn"
                onclick="toggleDesktopSidebar()"
                title="Perkecil atau perbesar sidebar">
            <i class="bi bi-list"></i>
        </button>
    </div>

    {{-- Navigasi --}}
    <nav class="nav flex-column p-3 gap-1"
         aria-label="Menu Navigasi">

        {{-- Dashboard: tersedia untuk semua role --}}
        <a href="{{ route('dashboard') }}"
           class="nav-link admin-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
           title="Dashboard">

            <i class="bi bi-grid-1x2-fill"></i>
            <span class="sidebar-label">Dashboard</span>
        </a>

        @if($isPetugas)

            {{-- MENU PETUGAS --}}

            <a href="{{ route('books.index') }}"
               class="nav-link admin-nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}"
               title="Katalog Buku">

                <i class="bi bi-book-half"></i>
                <span class="sidebar-label">Katalog Buku</span>
            </a>

            <a href="{{ route('categories.index') }}"
               class="nav-link admin-nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
               title="Kategori Buku">

                <i class="bi bi-tags-fill"></i>
                <span class="sidebar-label">Kategori Buku</span>
            </a>

            <a href="{{ route('shelves.index') }}"
               class="nav-link admin-nav-link {{ request()->routeIs('shelves.*') ? 'active' : '' }}"
               title="Rak Buku">

                <i class="bi bi-bookshelf"></i>
                <span class="sidebar-label">Rak Buku</span>
            </a>

            <a href="{{ route('book-transfers.index') }}"
            class="nav-link admin-nav-link {{ request()->routeIs('book-transfers.*') ? 'active' : '' }}"
            title="Perpindahan Rak">

                <i class="bi bi-arrow-left-right"></i>
                <span class="sidebar-label">Perpindahan Rak</span>
            </a>


            <a href="{{ route('loans.index') }}"
               class="nav-link admin-nav-link {{ request()->routeIs('loans.*') ? 'active' : '' }}"
               title="Peminjaman">

                <i class="bi bi-journal-arrow-up"></i>
                <span class="sidebar-label">Peminjaman</span>
            </a>

            <a href="{{ route('handovers.index') }}"
               class="nav-link admin-nav-link {{ request()->routeIs('handovers.*') ? 'active' : '' }}"
               title="Serah Terima Buku">

                <i class="bi bi-journal-arrow-down"></i>
                <span class="sidebar-label">Serah Terima Buku</span>
            </a>
            {{-- Pengembalian Buku --}}
            <a href="{{ route('returns.index') }}"
                class="nav-link admin-nav-link {{ request()->routeIs('returns.*') ? 'active' : '' }}"
                title="Pengembalian Buku">

                <i class="bi bi-arrow-return-left"></i>
                <span class="sidebar-label">Pengembalian Buku</span>
            </a>

            <a href="{{ route('reports.index') }}"
               class="nav-link admin-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
               title="Laporan">
                <i class="bi bi-bar-chart-line-fill"></i>
                <span class="sidebar-label">Laporan</span>
            </a>

        @else

            {{-- MENU ANGGOTA --}}

            <a href="{{ route('loans.index') }}"
               class="nav-link admin-nav-link {{ request()->routeIs('loans.index') ? 'active' : '' }}"
               title="Peminjaman Saya">

                <i class="bi bi-journal-text"></i>
                <span class="sidebar-label">Peminjaman Saya</span>
            </a>

            <a href="{{ route('loans.create') }}"
               class="nav-link admin-nav-link {{ request()->routeIs('loans.create') ? 'active' : '' }}"
               title="Ajukan Peminjaman">

                <i class="bi bi-plus-circle"></i>
                <span class="sidebar-label">Ajukan Peminjaman</span>
            </a>

        @endif

    </nav>

</aside>

<style>
    .admin-sidebar {
        color: white;
        transition: width .25s ease, min-width .25s ease;
    }

    .sidebar-logo {
        width: 45px;
        height: 45px;
        min-width: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: rgba(255,255,255,.15);
        font-size: 24px;
    }

    .admin-nav-link {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 14px;
        color: #dbeafe;
        font-size: 14px;
        font-weight: 500;
        border-radius: 8px;
        white-space: nowrap;
        transition: all .2s ease;
    }

    .admin-nav-link i {
        font-size: 19px;
        min-width: 22px;
        text-align: center;
    }

    .admin-nav-link:hover {
        color: white;
        background: rgba(255,255,255,.10);
    }

    .admin-nav-link.active {
        color: white;
        background: rgba(255,255,255,.20);
        font-weight: 600;
    }

    /* Tombol hamburger */
    .sidebar-toggle-btn {
        color: #dbeafe;
        border: 1px solid rgba(255,255,255,.2);
        padding: 5px 10px;
        font-size: 21px;
        line-height: 1;
        background: transparent;
    }

    .sidebar-toggle-btn:hover {
        background: rgba(255,255,255,.15);
        color: white;
    }

    /* Sidebar desktop diperkecil */
    @media (min-width: 992px) {
        .admin-layout.sidebar-collapsed .admin-sidebar {
            width: 82px;
            min-width: 82px;
        }

        .admin-layout.sidebar-collapsed .sidebar-brand {
            padding: 16px 18px !important;
        }

        .admin-layout.sidebar-collapsed .sidebar-brand > a {
            justify-content: center;
        }

        .admin-layout.sidebar-collapsed .sidebar-label {
            display: none !important;
        }

        .admin-layout.sidebar-collapsed .admin-nav-link {
            justify-content: center;
            padding: 12px 8px;
        }
    }

    /* Mobile */
    @media (max-width: 991.98px) {
        .admin-sidebar {
            width: 280px;
            min-width: 280px;
        }
    }
</style>
