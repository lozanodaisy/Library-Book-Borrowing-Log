<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::orderBy('title')->get();
        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn',
            'category' => 'nullable|string|max:100',
            'copies_available' => 'required|integer|min:0',
        ]);

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Book added successfully.');
    }

    // Day 3 methods (empty for now)
    public function show(Book $book) {}
    public function edit(Book $book) {}
    public function update(Request $request, Book $book) {}
    public function destroy(Book $book) {}
}