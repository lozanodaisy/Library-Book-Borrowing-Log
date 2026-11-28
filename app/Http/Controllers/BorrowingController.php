<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    // Temporary until Day 5
    public function index()
    {
        return 'Borrowing log coming on Day 5';
    }

    public function create()
    {
        // Only show books that still have copies available
        $books = Book::where('copies_available', '>', 0)
            ->orderBy('title')
            ->get();

        return view('borrowings.create', compact('books'));
    }

    public function store(Request $request)
    {
        // Business Rule #2: due date must be after today
        $data = $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255',
            'borrower_id_number' => 'nullable|string|max:50',
            'due_date' => 'required|date|after:today',
        ]);

        $book = Book::findOrFail($data['book_id']);

        // Business Rule #1: cannot borrow if no copies are available
        if ($book->copies_available < 1) {
            return back()
                ->withInput()
                ->with('error', 'No copies of this book are available.');
        }

        Borrowing::create($data + ['borrowed_at' => today()]);

        $book->decrement('copies_available');

        return redirect()->route('borrowings.create')
            ->with('success', 'Book borrowed successfully.');
    }
}