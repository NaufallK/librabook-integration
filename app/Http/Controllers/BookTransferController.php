<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookTransfer;
use App\Models\Shelf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookTransferController extends Controller
{
    // Menampilkan halaman perpindahan rak dan riwayat
    public function index(): View
    {
        $books = Book::with('shelf')
            ->orderBy('title')
            ->get();

        $shelves = Shelf::where('status', true)
            ->orderBy('code')
            ->get();

        $transfers = BookTransfer::with([
            'book',
            'fromShelf',
            'toShelf',
            'officer',
        ])
            ->latest('transferred_at')
            ->paginate(10);

        return view('book-transfers.index', compact(
            'books',
            'shelves',
            'transfers'
        ));
    }

    // Memproses perpindahan buku
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'book_id' => [
                'required',
                'integer',
                'exists:books,id',
            ],
            'to_shelf_id' => [
                'required',
                'integer',
                'exists:shelves,id',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        DB::transaction(function () use ($data) {

            // Mengunci buku
            $book = Book::whereKey($data['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Mengunci rak tujuan
            $targetShelf = Shelf::whereKey($data['to_shelf_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan rak tujuan aktif
            if (! $targetShelf->status) {
                throw ValidationException::withMessages([
                    'to_shelf_id' => 'Rak tujuan sedang tidak aktif.',
                ]);
            }

            // Pastikan bukan rak yang sama
            if ($book->shelf_id == $targetShelf->id) {
                throw ValidationException::withMessages([
                    'to_shelf_id' => 'Buku sudah berada di rak tersebut.',
                ]);
            }

            // Pastikan seluruh eksemplar tersedia
            if ((int) $book->stock_available !== (int) $book->stock_total) {
                throw ValidationException::withMessages([
                    'book_id' => 'Buku tidak dapat dipindahkan karena sebagian eksemplar masih dipinjam.',
                ]);
            }

            // Hitung kapasitas rak tujuan yang sudah terisi
            $occupiedCapacity = Book::where(
                'shelf_id',
                $targetShelf->id
            )->sum('stock_total');

            // Hitung kapasitas setelah perpindahan
            $newOccupiedCapacity = $occupiedCapacity + $book->stock_total;

            if ($newOccupiedCapacity > $targetShelf->capacity) {
                throw ValidationException::withMessages([
                    'to_shelf_id' => 'Kapasitas rak tujuan tidak mencukupi. Sisa kapasitas: '
                        .max(0, $targetShelf->capacity - $occupiedCapacity)
                        .' eksemplar.',
                ]);
            }

            // Simpan rak asal
            $fromShelfId = $book->shelf_id;

            // Catat riwayat perpindahan
            BookTransfer::create([
                'book_id' => $book->id,
                'from_shelf_id' => $fromShelfId,
                'to_shelf_id' => $targetShelf->id,
                'officer_id' => Auth::id(),
                'transferred_at' => now(),
                'notes' => $data['notes'] ?? null,
            ]);

            // Perbarui lokasi buku
            // Jumlah stok tidak diubah
            $book->update([
                'shelf_id' => $targetShelf->id,
            ]);
        });

        return redirect()
            ->route('book-transfers.index')
            ->with('success', 'Perpindahan buku berhasil dicatat.');
    }
}
