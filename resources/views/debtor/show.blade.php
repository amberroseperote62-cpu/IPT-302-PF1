@extends('layouts.app')

@section('content')
<a href="{{ route('debtor.index') }}">&larr; Back to debtors</a>
<h1 class="mt-2">{{ $debtor->name }}</h1>

<dl class="row">
    <dt class="col-sm-2">ID</dt><dd class="col-sm-10">{{ $debtor->id }}</dd>
    <dt class="col-sm-2">Address</dt><dd class="col-sm-10">{{ $debtor->address }}</dd>
    <dt class="col-sm-2">Phone</dt><dd class="col-sm-10">{{ $debtor->phone }}</dd>
    <dt class="col-sm-2">Credit Limit</dt><dd class="col-sm-10">{{ number_format($debtor->credit_limit, 2) }}</dd>
</dl>

<h2>Loans</h2>
<table class="table table-striped">
    <thead>
        <tr><th>ID</th><th>Type</th><th>Terms</th><th>Principal</th><th>Total Paid</th></tr>
    </thead>
    <tbody>
    @forelse ($loans as $loan)
        <tr>
            <td><a href="{{ route('loans.show', $loan) }}">{{ $loan->id }}</a></td>
            <td>{{ $loan->type }}</td>
            <td>{{ $loan->terms }}</td>
            <td>{{ number_format($loan->principal, 2) }}</td>
            <td>{{ number_format($loan->payments_sum_amount ?? 0, 2) }}</td>
        </tr>
    @empty
        <tr><td colspan="5">This debtor has no loans.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection