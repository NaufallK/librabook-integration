@extends('layouts.admin')

@section('title', 'Perpindahan Rak - LibraBook')
@section('breadcrumb', 'Perpindahan Rak')
@section('page-title', 'Perpindahan Rak Buku')
@section('page-description', 'Kelola lokasi penyimpanan dan riwayat perpindahan buku.')

@section('content')
<div class="space-y-6">

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="rounded-lg bg-green-100 px-4 py-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg bg-red-100 px-4 py-3 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg bg-red-100 px-4 py-3 text-red-800">
            <p class="font-semibold">Periksa kembali data berikut:</p>
            <ul class="mt-2 list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="rounded-lg bg-blue-100 p-3">
                    <span class="material-symbols-outlined text-blue-700">
                        menu_book
                    </span>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Buku Terdaftar</p>
                    <h2 class="text-2xl font-bold text-navy-primary">
                        {{ $books->count() }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="rounded-lg bg-green-100 p-3">
                    <span class="material-symbols-outlined text-green-700">
                        swap_horiz
                    </span>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Riwayat Perpindahan</p>
                    <h2 class="text-2xl font-bold text-navy-primary">
                        {{ $transfers->total() }}
                    </h2>
                </div>
            </div>
        </div>

    </div>

    {{-- Form Perpindahan --}}
    <div class="rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-5 py-4">
            <h2 class="font-semibold text-navy-primary">
                Form Perpindahan Buku
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Pilih buku dan tentukan lokasi rak yang baru.
            </p>
        </div>

        <form action="{{ route('book-transfers.store') }}"
              method="POST"
              class="space-y-5 p-5">

            @csrf

            <div>
                <label for="book_id"
                       class="mb-2 block text-sm font-medium text-gray-700">
                    Pilih Buku
                </label>

                <select name="book_id"
                        id="book_id"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:outline-none">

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

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Lokasi Rak Saat Ini
                </label>

                <div id="current-shelf"
                     class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-gray-600">
                    Pilih buku terlebih dahulu.
                </div>
            </div>

            <div>
                <label for="to_shelf_id"
                       class="mb-2 block text-sm font-medium text-gray-700">
                    Pindahkan Ke Rak
                </label>

                <select name="to_shelf_id"
                        id="to_shelf_id"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:outline-none">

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

            <div>
                <label for="notes"
                       class="mb-2 block text-sm font-medium text-gray-700">
                    Catatan (Opsional)
                </label>

                <textarea name="notes"
                          id="notes"
                          rows="3"
                          maxlength="500"
                          placeholder="Contoh: Penataan ulang koleksi buku."
                          class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:outline-none">{{ old('notes') }}</textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                        onclick="return confirm('Apakah Anda yakin ingin memindahkan buku ini?')"
                        class="inline-flex items-center gap-2 rounded-lg bg-navy-primary px-5 py-3 text-sm font-medium text-white hover:bg-blue-800">

                    <span class="material-symbols-outlined text-lg">
                        swap_horiz
                    </span>

                    Proses Perpindahan
                </button>
            </div>

        </form>
    </div>

    {{-- Riwayat Perpindahan --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-5 py-4">
            <h2 class="font-semibold text-navy-primary">
                Riwayat Perpindahan Buku
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Catatan seluruh perpindahan lokasi buku.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Buku</th>
                        <th class="px-5 py-3">Rak Asal</th>
                        <th class="px-5 py-3">Rak Tujuan</th>
                        <th class="px-5 py-3">Petugas</th>
                        <th class="px-5 py-3">Catatan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($transfers as $transfer)

                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ $transfer->transferred_at->format('d/m/Y H:i') }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-medium text-navy-primary">
                                    {{ $transfer->book->title ?? '-' }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $transfer->book->code ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                {{ $transfer->fromShelf->code ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                    {{ $transfer->toShelf->code ?? '-' }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                {{ $transfer->officer->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $transfer->notes ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6"
                                class="px-5 py-10 text-center text-gray-500">
                                Belum ada riwayat perpindahan buku.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="border-t border-gray-200 px-5 py-4">
            {{ $transfers->links() }}
        </div>

    </div>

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

            currentShelf.textContent =
                'Rak saat ini: ' + selected.dataset.shelf;
        }

        bookSelect.addEventListener('change', updateCurrentShelf);

        updateCurrentShelf();
    });
</script>

@endsection
