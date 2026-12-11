<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BorrowingController extends Controller
{
    /**
     * Display the borrowing log.
     */
    public function index(): View
    {
        $borrowings = Borrowing::query()
            ->with('book')
            ->latest('borrowed_at')
            ->paginate(10);

        $stats = [
            'active' => Borrowing::query()->whereNull('returned_at')->count(),
            'overdue' => Borrowing::query()
                ->whereNull('returned_at')
                ->whereDate('due_date', '<', today())
                ->count(),
            'returned' => Borrowing::query()->whereNotNull('returned_at')->count(),
            'total' => Borrowing::query()->count(),
        ];

        return view('borrowings.index', compact('borrowings', 'stats'));
    }

    /**
     * Show the form for creating a new borrowing.
     */
    public function create(): View
    {
        $books = Book::query()
            ->where('copies_available', '>', 0)
            ->orderBy('title')
            ->get();

        return view('borrowings.create', compact('books'));
    }

    /**
     * Store a newly created borrowing and update the book's stock.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'borrower_name' => ['required', 'string', 'max:255'],
            'id_number' => ['required', 'string', 'max:255'],
            'due_date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        DB::transaction(function () use ($validated): void {
            $book = Book::query()
                ->lockForUpdate()
                ->findOrFail($validated['book_id']);

            if ($book->copies_available < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'This book has no copies available.',
                ]);
            }

            $book->decrement('copies_available');

            Borrowing::create([
                'book_id' => $book->id,
                'borrower_name' => $validated['borrower_name'],
                'id_number' => $validated['id_number'],
                'borrowed_at' => now(),
                'due_date' => $validated['due_date'],
            ]);
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Borrowing recorded successfully.');
    }

    /**
     * Mark a borrowing as returned and restore the book's stock.
     */
    public function returnBook(Borrowing $borrowing): RedirectResponse
    {
        $returned = DB::transaction(function () use ($borrowing): bool {
            $locked = Borrowing::query()
                ->lockForUpdate()
                ->findOrFail($borrowing->getKey());

            if ($locked->returned_at !== null) {
                return false;
            }

            $locked->update(['returned_at' => now()]);

            Book::query()
                ->whereKey($locked->book_id)
                ->increment('copies_available');

            return true;
        });

        if (! $returned) {
            return redirect()
                ->route('borrowings.index')
                ->with('error', 'This borrowing has already been returned.');
        }

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Book returned successfully.');
    }
}
