<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_transfers', function (Blueprint $table) {
            $table->id();

            // Buku yang dipindahkan
            $table->foreignId('book_id')
                ->constrained('books')
                ->restrictOnDelete();

            // Rak asal
            $table->foreignId('from_shelf_id')
                ->constrained('shelves')
                ->restrictOnDelete();

            // Rak tujuan
            $table->foreignId('to_shelf_id')
                ->constrained('shelves')
                ->restrictOnDelete();

            // Petugas yang melakukan perpindahan
            $table->foreignId('officer_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Waktu perpindahan
            $table->timestamp('transferred_at');

            // Catatan tambahan
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_transfers');
    }
};
