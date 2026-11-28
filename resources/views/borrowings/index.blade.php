@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Borrowing Log</h2>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">Borrow a Book</a>
</div>

<div class="mb-3 btn-group">
    @foreach (['all' => 'All', 'borrowed' => 'Borrowed', 'overdue' => 'Overdue', 'returned' => 'Returned'] as $key => $label)
        <a href="{{ route('borrowings.index', ['status' => $key]) }}"
           class="btn btn-outline-primary {{ $status === $key ? 'active' : '' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Book</th>
            <th>Borrower</th>
            <th>ID No.</th>
            <th>Borrowed</th>
            <th>Due</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($borrowings as $b)
        <tr class="{{ $b->status === 'Overdue' ? 'table-danger' : '' }}">
            <td>{{ $b->book->title }}</td>
            <td>{{ $b->borrower_name }}</td>
            <td>{{ $b->borrower_id_number }}</td>
            <td>{{ $b->borrowed_at->format('M d, Y') }}</td>
            <td>{{ $b->due_date->format('M d, Y') }}</td>
            <td>
                @if ($b->status === 'Overdue')
                    <span class="badge bg-danger">Overdue</span>
                @elseif ($b->status === 'Borrowed')
                <span class="badge" style="background-color: #6F4E37;">Borrowed</span>
                @else
                    <span class="badge bg-success">Returned</span>
                @endif
            </td>
            <td>
                @unless ($b->returned_at)
                    <form action="{{ route('borrowings.return', $b) }}" method="POST"
                          onsubmit="return confirm('Mark this book as returned?')">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-sm btn-success">Return</button>
                    </form>
                @endunless
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="text-center">No records found.</td>
        </tr>
    @endforelse
    </tbody>
</table>
@endsection