<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    /**
     * Display a listing of the books.
     */
    public function index(): View
    {
        $books = Book::query()->latest()->paginate(10);

        $stats = [
            'titles' => Book::query()->count(),
            'copies' => (int) Book::query()->sum('copies_available'),
            'onLoan' => Borrowing::query()->whereNull('returned_at')->count(),
            'overdue' => Borrowing::query()
                ->whereNull('returned_at')
                ->whereDate('due_date', '<', today())
                ->count(),
        ];

        return view('books.index', compact('books', 'stats'));
    }

    /**
     * Show the form for creating a new book.
     */
    public function create(): View
    {
        return view('books.create');
    }

    /**
     * Store a newly created book in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'copies_available' => ['required', 'integer', 'min:0'],
        ]);

        $book = Book::create($validated);

        return redirect()
            ->route('books.show', $book)
            ->with('success', 'Book created successfully.');
    }

    /**
     * Display the book and its borrowing history.
     */
    public function show(Book $book): View
    {
        $book->load([
            'borrowings' => fn ($query) => $query
                ->with('book')
                ->latest('borrowed_at'),
        ]);

        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified book.
     */
    public function edit(Book $book): View
    {
        return view('books.edit', compact('book'));
    }

    /**
     * Update the specified book in storage.
     */
    public function update(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'copies_available' => ['required', 'integer', 'min:0'],
        ]);

        $book->update($validated);

        return redirect()
            ->route('books.show', $book)
            ->with('success', 'Book updated successfully.');
    }

    /**
     * Remove the specified book from storage.
     */
    public function destroy(Book $book): RedirectResponse
    {
        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Book deleted successfully.');
    }
}
