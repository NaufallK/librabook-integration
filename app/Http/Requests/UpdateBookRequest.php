<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $book = $this->route('book');
        $borrowedCount = $book->stock_total - $book->stock_available;

        return [
            'category_id' => ['required', 'exists:categories,id'],
            'shelf_id' => ['required', 'exists:shelves,id'],
            'code' => ['required', 'string', 'max:50', Rule::unique('books', 'code')->ignore($book->id)],
            'isbn' => ['nullable', 'string', 'max:30', Rule::unique('books', 'isbn')->ignore($book->id)],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'publication_year' => ['nullable', 'integer', 'min:1900', 'max:'.date('Y')],
            'stock_total' => ['required', 'integer', 'min:'.$borrowedCount],
        ];
    }

    public function messages(): array
    {
        return [
            'stock_total.min' => 'Stok total tidak boleh lebih kecil dari jumlah buku yang sedang dipinjam.',
        ];
    }
}
