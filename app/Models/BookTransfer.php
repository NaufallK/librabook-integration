<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookTransfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'from_shelf_id',
        'to_shelf_id',
        'officer_id',
        'transferred_at',
        'notes',
    ];

    protected $casts = [
        'transferred_at' => 'datetime',
    ];

    // Buku yang dipindahkan
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    // Rak asal
    public function fromShelf(): BelongsTo
    {
        return $this->belongsTo(
            Shelf::class,
            'from_shelf_id'
        );
    }

    // Rak tujuan
    public function toShelf(): BelongsTo
    {
        return $this->belongsTo(
            Shelf::class,
            'to_shelf_id'
        );
    }

    // Petugas yang melakukan perpindahan
    public function officer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'officer_id'
        );
    }
}
