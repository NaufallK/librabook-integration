<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LoanController extends Controller
{
    // Daftar seluruh peminjaman
    public function index(): View
    {
        /**
         * @var User $user
         */
        $user = Auth::user();

        $query = Loan::with(['user', 'details.book'])->latest();

        if ($user->hasRole('anggota')) {
            $query->where('user_id', $user->id);
        }

        $loans = $query->paginate(10);

        return view('loans.index', compact('loans'));
    }

    // Form pengajuan peminjaman anggota
    public function create(): View
    {
        $books = Book::where('stock_available', '>', 0)
            ->orderBy('title')
            ->get();

        return view('loans.create', compact('books'));
    }

    // Menyimpan pengajuan peminjaman anggota
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'due_date' => ['required', 'date', 'after:today'],
            'books' => ['required', 'array', 'min:1'],
            'books.*' => ['exists:books,id'],
            'quantities' => ['array'],
            'quantities.*' => ['integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            DB::transaction(function () use ($data) {
                $loan = Loan::create([
                    'loan_number' => 'LN-'.now()->format('Ymd').'-'.strtoupper(Str::random(4)),
                    'user_id' => Auth::id(),
                    'loan_date' => now()->toDateString(),
                    'due_date' => $data['due_date'],
                    'status' => 'diajukan',
                    'notes' => $data['notes'] ?? null,
                ]);

                foreach ($data['books'] as $bookId) {
                    $quantity = (int) ($data['quantities'][$bookId] ?? 1);

                    $book = Book::whereKey($bookId)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($book->stock_available < $quantity) {
                        throw new \RuntimeException(
                            "Stok buku '{$book->title}' tidak mencukupi."
                        );
                    }

                    $loan->details()->create([
                        'book_id' => $bookId,
                        'quantity' => $quantity,
                    ]);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('loans.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }

    // T2: Daftar pengajuan yang menunggu persetujuan petugas
    public function approvalIndex(): View
    {
        $loans = Loan::with(['user', 'details.book'])
            ->where('status', 'diajukan')
            ->latest()
            ->paginate(10);

        return view('loans.approval', compact('loans'));
    }

    // T2: Menyetujui pengajuan peminjaman
    public function approve(Loan $loan): RedirectResponse
    {
        try {
            DB::transaction(function () use ($loan) {
                $lockedLoan = Loan::whereKey($loan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedLoan->status !== 'diajukan') {
                    throw new \RuntimeException(
                        'Pengajuan ini sudah diproses sebelumnya.'
                    );
                }

                $lockedLoan->load('details.book');

                foreach ($lockedLoan->details as $detail) {
                    $book = Book::whereKey($detail->book_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($book->stock_available < $detail->quantity) {
                        throw new \RuntimeException(
                            "Stok buku '{$book->title}' tidak mencukupi."
                        );
                    }

                    $book->decrement(
                        'stock_available',
                        $detail->quantity
                    );
                }

                $lockedLoan->update([
                    'status' => 'disetujui',
                    'approved_by' => Auth::id(),
                    'approved_at' => now(),
                    'rejection_note' => null,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('loans.approvals')
            ->with('success', 'Pengajuan peminjaman berhasil disetujui.');
    }

    // T2: Menolak pengajuan peminjaman
    public function reject(Request $request, Loan $loan): RedirectResponse
    {
        $data = $request->validate([
            'rejection_note' => ['required', 'string', 'max:500'],
        ]);

        try {
            DB::transaction(function () use ($loan, $data) {
                $lockedLoan = Loan::whereKey($loan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedLoan->status !== 'diajukan') {
                    throw new \RuntimeException(
                        'Pengajuan ini sudah diproses sebelumnya.'
                    );
                }

                $lockedLoan->update([
                    'status' => 'ditolak',
                    'rejection_note' => $data['rejection_note'],
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('loans.approvals')
            ->with('success', 'Pengajuan peminjaman berhasil ditolak.');
    }
}
