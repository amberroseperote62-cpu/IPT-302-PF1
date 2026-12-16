<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Display the Daily Collection Report filtered by a single date and optional search query.
     */
    public function dailyCollection(Request $request)
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $date = $validated['date'] ?? null;
        $search = trim($validated['search'] ?? '');
        $payments = collect();

        if ($date !== null) {
            $query = Payment::query()
                ->with([
                    'loan' => fn ($loanQuery) => $loanQuery
                        ->with('debtor:id,name')
                        ->withSum('payments', 'amount'),
                ])
                ->whereDate('paid_at', $date);

            if ($search !== '') {
                $like = '%' . $search . '%';
                $query->where(function ($subQuery) use ($like, $search) {
                    $subQuery
                        ->where('loan_id', 'like', $like)
                        ->orWhere('or_no', 'like', $like)
                        ->orWhere('payee', 'like', $like)
                        ->orWhereHas('loan.debtor', function ($debtorQuery) use ($like) {
                            $debtorQuery->where('name', 'like', $like);
                        });

                    if (ctype_digit($search)) {
                        $subQuery->orWhere('loan_id', (int) $search);
                    }
                });
            }

            $payments = $query
                ->orderBy('created_at')
                ->orderBy('id')
                ->get();
        }

        return view('reports.daily-collection', [
            'date' => $date,
            'search' => $search,
            'payments' => $payments,
        ]);
    }
}
