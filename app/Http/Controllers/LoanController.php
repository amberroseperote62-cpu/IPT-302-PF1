<?php

namespace App\Http\Controllers;

use App\Models\Loan;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with('debtor:id,name')->orderBy('id')->paginate(15);
        return view('loans.index', compact('loans'));
    }

    public function show(Loan $loan)
    {
        $loan->load('debtor:id,name');
        $payments = $loan->payments()->orderBy('paid_at')->get();
        return view('loans.show', compact('loan', 'payments'));
    }
}