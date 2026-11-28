<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $borrowings = Borrowing::with('book')
            ->when($status === 'borrowed', fn ($q) => $q->whereNull('returned_at')->where('due_date', '>=', today()))
            ->when($status === 'overdue', fn ($q) => $q->whereNull('returned_at')->where('due_date', '<', today()))
            ->when($status === 'returned', fn ($q) => $q->whereNotNull('returned_at'))
            ->latest('borrowed_at')
            ->latest('id')
            ->get();

        return view('borrowings.index', compact('borrowings', 'status'));
    }

    public function create()
    {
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

        // Business Rule #1
        if ($book->copies_available < 1) {
            return back()
                ->withInput()
                ->with('error', 'No copies of this book are available.');
        }

        Borrowing::create($data + ['borrowed_at' => today()]);

        $book->decrement('copies_available');

        return redirect()->route('borrowings.index')
            ->with('success', 'Book borrowed successfully.');
    }

    public function returnBook(Borrowing $borrowing)
    {
        // Business Rule #5: cannot return twice
        if ($borrowing->returned_at) {
            return back()->with('error', 'This book has already been returned.');
        }

        $borrowing->update(['returned_at' => today()]);

        $borrowing->book->increment('copies_available');

        return back()->with('success', 'Book returned successfully.');
    }
}