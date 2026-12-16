<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['loan_id', 'paid_at', 'or_no', 'payee', 'amount', 'payment_allocation'];

    protected $casts = ['paid_at' => 'date'];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    /**
     * Format the payment time for display, falling back to created_at when paid_at has no time component.
     */
    public function displayTime(): string
    {
        if ($this->paid_at && $this->paid_at->format('H:i:s') !== '00:00:00') {
            return $this->paid_at->format('g:i A');
        }

        return $this->created_at?->format('g:i A') ?? '-';
    }
}