@extends('layouts.app')

@section('content')
<h2>{{ $book->title }}</h2>

<p>
    <strong>Author:</strong> {{ $book->author }}<br>
    <strong>ISBN:</strong> {{ $book->isbn }}<br>
    <strong>Category:</strong> {{ $book->category }}<br>
    <strong>Copies available:</strong> {{ $book->copies_available }}
</p>

<h4>Borrowing History</h4>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Borrower</th>
            <th>ID No.</th>
            <th>Borrowed</th>
            <th>Due</th>
            <th>Returned</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($book->borrowings as $b)
        <tr class="{{ $b->status === 'Overdue' ? 'table-danger' : '' }}">
            <td>{{ $b->borrower_name }}</td>
            <td>{{ $b->borrower_id_number }}</td>
            <td>{{ $b->borrowed_at->format('M d, Y') }}</td>
            <td>{{ $b->due_date->format('M d, Y') }}</td>
            <td>{{ $b->returned_at?->format('M d, Y') ?? '—' }}</td>
            <td>{{ $b->status }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center">No borrowing history.</td>
        </tr>
    @endforelse
    </tbody>
</table>

<a href="{{ route('books.index') }}" class="btn btn-secondary">Back</a>
@endsection