<?php

namespace App\Http\Controllers;

use App\Models\Shelf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShelfController extends Controller
{
    // Menampilkan daftar rak
    public function index(Request $request)
    {
        $query = Shelf::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('code', 'ilike', "%{$search}%")
                    ->orWhere('location', 'ilike', "%{$search}%");
            });
        }

        $shelves = $query->latest()->paginate(10)->withQueryString();

        return view('admin.shelves.index', compact('shelves'));
    }

    // Menampilkan form tambah rak
    public function create()
    {
        return view('admin.shelves.create');
    }

    // Menyimpan rak baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:shelves,code',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|boolean',
        ]);

        Shelf::create($validated);

        return redirect()->route('shelves.index')
            ->with('success', 'Rak berhasil ditambahkan.');
    }

    // Menampilkan detail rak
    public function show(Shelf $shelf)
    {
        return view('admin.shelves.show', compact('shelf'));
    }

    // Menampilkan form edit rak
    public function edit(Shelf $shelf)
    {
        return view('admin.shelves.edit', compact('shelf'));
    }

    // Memperbarui data rak
    public function update(Request $request, Shelf $shelf)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('shelves', 'code')->ignore($shelf->id),
            ],
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|boolean',
        ]);

        $shelf->update($validated);

        return redirect()->route('shelves.index')
            ->with('success', 'Data rak berhasil diperbarui.');
    }

    // Menghapus rak
    public function destroy(Shelf $shelf)
    {
        if ($shelf->books()->exists()) {
            return redirect()->route('shelves.index')
                ->with('error', 'Rak tidak dapat dihapus karena masih digunakan buku.');
        }

        $shelf->delete();

        return redirect()->route('shelves.index')
            ->with('success', 'Rak berhasil dihapus.');
    }
}
