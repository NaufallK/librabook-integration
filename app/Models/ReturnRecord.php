<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReturnRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_detail_id',
        'officer_id',
        'quantity',
        'returned_at',
        'late_days',
        'fine_amount',
        'notes',
    ];

    protected $casts = [
        'returned_at' => 'datetime',
    ];

    public function loanDetail(): BelongsTo
    {
        return $this->belongsTo(LoanDetail::class);
    }

    public function officer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'officer_id');
    }
}
