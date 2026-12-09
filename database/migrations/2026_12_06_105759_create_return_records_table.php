<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('return_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('loan_detail_id')
                ->constrained('loan_details')
                ->restrictOnDelete();

            $table->foreignId('officer_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->unsignedInteger('quantity');

            $table->timestamp('returned_at');

            $table->unsignedInteger('late_days')->default(0);

            $table->unsignedBigInteger('fine_amount')->default(0);

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('return_records');
    }
};
