@extends('layouts.app')

@section('content')
<h1>Debtors</h1>

<table class="table table-striped">
    <thead>
        <tr><th>ID</th><th>Name</th><th>Address</th><th>Phone</th><th>Credit Limit</th></tr>
    </thead>
    <tbody>
    @forelse ($debtors as $debtor)
        <tr>
            <td>{{ $debtor->id }}</td>
            <td><a href="{{ route('debtor.show', $debtor) }}">{{ $debtor->name }}</a></td>
            <td>{{ $debtor->address }}</td>
            <td>{{ $debtor->phone }}</td>
            <td>{{ number_format($debtor->credit_limit, 2) }}</td>
        </tr>
    @empty
        <tr><td colspan="5">No debtors found.</td></tr>
    @endforelse
    </tbody>
</table>

{{ $debtors->links() }}
@endsection