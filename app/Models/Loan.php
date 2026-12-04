<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = ['debtor_id', 'type', 'terms', 'principal'];

    public function debtor()
    {
        return $this->belongsTo(Debtor::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}