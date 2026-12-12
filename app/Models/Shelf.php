<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shelf extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'location',
        'capacity',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'capacity' => 'integer',
    ];

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
