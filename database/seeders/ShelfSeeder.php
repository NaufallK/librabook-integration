<?php

namespace Database\Seeders;

use App\Models\Shelf;
use Illuminate\Database\Seeder;

class ShelfSeeder extends Seeder
{
    public function run(): void
    {
        foreach (range(1, 6) as $number) {
            Shelf::firstOrCreate(
                ['code' => sprintf('RAK-%02dA', $number)],
                [
                    'location' => 'Lantai '.(($number + 1) % 3 + 1),
                    'capacity' => 100,
                    'status' => true,
                ]
            );
        }
    }
}
