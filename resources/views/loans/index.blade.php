@extends('layouts.app')

@section('content')
<h1>Loans</h1>

<table class="table table-striped">
    <thead>
        <tr><th>ID</th><th>Debtor Name</th><th>Type</th><th>Terms</th><th>Principal</th></tr>
    </thead>
    <tbody>
    @forelse ($loans as $loan)
        <tr>
            <td><a href="{{ route('loans.show', $loan) }}">{{ $loan->id }}</a></td>
            <td><a href="{{ route('debtor.show', $loan->debtor_id) }}">{{ $loan->debtor->name }}</a></td>
            <td>{{ $loan->type }}</td>
            <td>{{ $loan->terms }}</td>
            <td>{{ number_format($loan->principal, 2) }}</td>
        </tr>
    @empty
        <tr><td colspan="5">No loans found.</td></tr>
    @endforelse
    </tbody>
</table>

{{ $loans->links() }}
@endsection