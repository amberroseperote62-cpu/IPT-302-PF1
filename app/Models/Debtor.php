<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Debtor extends Model
{
    protected $fillable = ['name', 'address', 'phone', 'credit_limit'];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
