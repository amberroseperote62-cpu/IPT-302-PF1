@extends('layouts.app')

@section('content')
<a href="{{ route('loans.index') }}">&larr; Back to loans</a>
<h1 class="mt-2">Loan #{{ $loan->id }}</h1>

<dl class="row">
    <dt class="col-sm-2">Debtor</dt>
    <dd class="col-sm-10"><a href="{{ route('debtor.show', $loan->debtor_id) }}">{{ $loan->debtor->name }}</a></dd>
    <dt class="col-sm-2">Type</dt><dd class="col-sm-10">{{ $loan->type }}</dd>
    <dt class="col-sm-2">Terms</dt><dd class="col-sm-10">{{ $loan->terms }}</dd>
    <dt class="col-sm-2">Principal</dt><dd class="col-sm-10">{{ number_format($loan->principal, 2) }}</dd>
</dl>

<h2>Payments</h2>
<table class="table table-striped">
    <thead>
        <tr><th>Date</th><th>OR No</th><th>Payee</th><th>Amount</th></tr>
    </thead>
    <tbody>
    @forelse ($payments as $payment)
        <tr>
            <td>{{ $payment->paid_at->format('Y-m-d') }}</td>
            <td>{{ $payment->or_no }}</td>
            <td>{{ $payment->payee }}</td>
            <td>{{ number_format($payment->amount, 2) }}</td>
        </tr>
    @empty
        <tr><td colspan="4">No payments recorded.</td></tr>
    @endforelse
    </tbody>
    @if ($payments->isNotEmpty())
    <tfoot>
        <tr><th colspan="3">Total</th><th>{{ number_format($payments->sum('amount'), 2) }}</th></tr>
    </tfoot>
    @endif
</table>
@endsection