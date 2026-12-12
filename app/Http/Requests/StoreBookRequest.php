<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'shelf_id' => ['required', 'exists:shelves,id'],
            'code' => ['required', 'string', 'max:50', 'unique:books,code'],
            'isbn' => ['nullable', 'string', 'max:30', 'unique:books,isbn'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'publication_year' => ['nullable', 'integer', 'min:1900', 'max:'.date('Y')],
            'stock_total' => ['required', 'integer', 'min:0'],
        ];
    }
}
