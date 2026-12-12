<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Pemrograman', 'description' => 'Buku pengembangan perangkat lunak dan pemrograman.'],
            ['name' => 'Basis Data', 'description' => 'Buku perancangan dan pengelolaan basis data.'],
            ['name' => 'Jaringan Komputer', 'description' => 'Buku jaringan, protokol, dan infrastruktur.'],
            ['name' => 'Sistem Operasi', 'description' => 'Buku sistem operasi dan administrasi sistem.'],
            ['name' => 'Rekayasa Perangkat Lunak', 'description' => 'Buku analisis, desain, dan pengujian perangkat lunak.'],
            ['name' => 'Kecerdasan Buatan', 'description' => 'Buku kecerdasan buatan dan pembelajaran mesin.'],
        ] as $category) {
            Category::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}
