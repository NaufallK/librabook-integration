<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Shelf;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['code' => 'BK-001', 'isbn' => '9786020010011', 'title' => 'Pemrograman Laravel Modern', 'author' => 'Andi Pratama', 'publisher' => 'Informatika', 'publication_year' => 2024, 'category' => 'Pemrograman', 'shelf' => 'RAK-01A', 'stock' => 8],
            ['code' => 'BK-002', 'isbn' => '9786020010028', 'title' => 'Dasar-Dasar Basis Data', 'author' => 'Budi Santoso', 'publisher' => 'Elex Media', 'publication_year' => 2023, 'category' => 'Basis Data', 'shelf' => 'RAK-02A', 'stock' => 7],
            ['code' => 'BK-003', 'isbn' => '9786020010035', 'title' => 'Jaringan Komputer Praktis', 'author' => 'Citra Lestari', 'publisher' => 'Andi', 'publication_year' => 2022, 'category' => 'Jaringan Komputer', 'shelf' => 'RAK-03A', 'stock' => 6],
            ['code' => 'BK-004', 'isbn' => '9786020010042', 'title' => 'Pengantar Sistem Operasi', 'author' => 'Deni Kurniawan', 'publisher' => 'Graha Ilmu', 'publication_year' => 2021, 'category' => 'Sistem Operasi', 'shelf' => 'RAK-04A', 'stock' => 5],
            ['code' => 'BK-005', 'isbn' => '9786020010059', 'title' => 'Rekayasa Perangkat Lunak', 'author' => 'Eka Wulandari', 'publisher' => 'Informatika', 'publication_year' => 2024, 'category' => 'Rekayasa Perangkat Lunak', 'shelf' => 'RAK-05A', 'stock' => 8],
            ['code' => 'BK-006', 'isbn' => '9786020010066', 'title' => 'Kecerdasan Buatan untuk Pemula', 'author' => 'Fajar Nugroho', 'publisher' => 'Mitra Wacana', 'publication_year' => 2023, 'category' => 'Kecerdasan Buatan', 'shelf' => 'RAK-06A', 'stock' => 6],
        ];

        foreach ($books as $book) {
            $stock = $book['stock'];
            Book::updateOrCreate(
                ['code' => $book['code']],
                [
                    'category_id' => Category::where('name', $book['category'])->value('id'),
                    'shelf_id' => Shelf::where('code', $book['shelf'])->value('id'),
                    'isbn' => $book['isbn'],
                    'title' => $book['title'],
                    'author' => $book['author'],
                    'publisher' => $book['publisher'],
                    'publication_year' => $book['publication_year'],
                    'stock_total' => $stock,
                    'stock_available' => $stock,
                ]
            );
        }
    }
}
