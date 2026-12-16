@extends('layouts.app')

@section('content')
<h1 class="mb-4">Daily Collection Report</h1>

<form method="GET" action="{{ route('reports.daily-collection') }}" class="mb-4">
    <div class="row g-3 align-items-end mb-3">
        <div class="col-md-4">
            <label for="date" class="form-label">Date</label>
            <input
                type="date"
                id="date"
                name="date"
                class="form-control @error('date') is-invalid @enderror"
                value="{{ old('date', $date) }}"
                required
            >
            @error('date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Generate</button>
        </div>
    </div>

    <div class="input-group">
        <input
            type="search"
            id="search"
            name="search"
            class="form-control"
            value="{{ $search }}"
            placeholder="Search by debtor name, loan ID, or OR no..."
            aria-label="Search payments"
        >
        <button type="submit" class="btn btn-outline-secondary">Go</button>
        @if ($search !== '' && $date !== null)
            <a href="{{ route('reports.daily-collection', ['date' => $date]) }}" class="btn btn-outline-danger">Clear</a>
        @endif
    </div>
</form>

@if ($date === null)
    <div class="alert alert-info">
        Select a date and click <strong>Generate</strong> to view the Daily Collection Report.
    </div>
@else
    <p class="text-muted">
        Showing payments received on <strong>{{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</strong>
        @if ($search !== '')
            matching <strong>"{{ $search }}"</strong>
        @endif
    </p>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Time</th>
                <th>Loan ID</th>
                <th>Debtor Name</th>
                <th>Amount</th>
                <th>Payment Allocation</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($payments as $payment)
            @php
                $loan = $payment->loan;
                $totalPaid = (float) ($loan?->payments_sum_amount ?? 0);
                $balance = max(0, (float) ($loan?->principal ?? 0) - $totalPaid);
                $allocation = $payment->payment_allocation;

                if ($allocation === null || trim($allocation) === '') {
                    $period = $payment->paid_at ? $payment->paid_at->format('M Y') : '';
                    $allocation = trim($period . ' ' . number_format((float) $payment->amount, 2) . ' Bal: ' . number_format($balance, 2));
                }
            @endphp
            <tr>
                <td>{{ $payment->displayTime() }}</td>
                <td>
                    <a href="{{ route('loans.show', $payment->loan_id) }}">{{ $payment->loan_id }}</a>
                </td>
                <td>
                    @if ($loan && $loan->debtor)
                        <a href="{{ route('debtor.show', $loan->debtor_id) }}">{{ $loan->debtor->name }}</a>
                    @else
                        -
                    @endif
                </td>
                <td>{{ number_format((float) $payment->amount, 2) }}</td>
                <td>{!! nl2br(e($allocation)) !!}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No payments found for this date.</td>
            </tr>
        @endforelse
        </tbody>
        @if ($payments->isNotEmpty())
        <tfoot>
            <tr>
                <th colspan="3">Total</th>
                <th>{{ number_format((float) $payments->sum('amount'), 2) }}</th>
                <th></th>
            </tr>
        </tfoot>
        @endif
    </table>
@endif
@endsection
