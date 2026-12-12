<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use App\Models\Category;
use App\Models\Shelf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $books = Book::with(['category', 'shelf'])
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'ilike', "%{$search}%")
                        ->orWhere('author', 'ilike', "%{$search}%")
                        ->orWhere('code', 'ilike', "%{$search}%")
                        ->orWhere('isbn', 'ilike', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.books.index', compact('books', 'search'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $shelves = Shelf::orderBy('code')->get();

        return view('admin.books.create', compact('categories', 'shelves'));
    }

    public function store(StoreBookRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['stock_available'] = $data['stock_total'];

        Book::create($data);

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show(Book $book): View
    {
        $book->load(['category', 'shelf']);

        return view('admin.books.show', compact('book'));
    }

    public function edit(Book $book): View
    {
        $categories = Category::orderBy('name')->get();
        $shelves = Shelf::orderBy('code')->get();

        return view(
            'admin.books.edit',
            compact('book', 'categories', 'shelves')
        );
    }

    public function update(
        UpdateBookRequest $request,
        Book $book
    ): RedirectResponse {
        $data = $request->validated();

        $borrowedCount = $book->stock_total - $book->stock_available;
        $data['stock_available'] = $data['stock_total'] - $borrowedCount;

        $book->update($data);

        return redirect()
            ->route('books.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        if ($book->stock_available < $book->stock_total) {
            return back()->with(
                'error',
                'Buku tidak dapat dihapus karena masih ada yang dipinjam.'
            );
        }

        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}
