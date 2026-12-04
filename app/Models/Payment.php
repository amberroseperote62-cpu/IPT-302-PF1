<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['loan_id', 'paid_at', 'or_no', 'payee', 'amount'];

    protected $casts = ['paid_at' => 'date'];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}