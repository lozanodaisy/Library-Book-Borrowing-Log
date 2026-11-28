@extends('layouts.app')

@section('content')
<h2>Add Book</h2>

<form action="{{ route('books.store') }}" method="POST">
    @csrf
    @include('books._form', ['book' => new \App\Models\Book])
</form>
@endsection