<?php

namespace App\Http\Controllers;

use App\Models\Debtor;

class DebtorController extends Controller
{
    public function index()
    {
        $debtors = Debtor::orderBy('id')->paginate(15);
        return view('debtor.index', compact('debtors'));
    }

    public function show(Debtor $debtor)
    {
        $loans = $debtor->loans()->withSum('payments', 'amount')->get();
        return view('debtor.show', compact('debtor', 'loans'));
    }
}