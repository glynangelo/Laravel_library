@extends('layouts.app')

@section('title', 'New borrowing')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">The loan desk</span>
            <h1>Send a book on an adventure</h1>
            <p class="muted">Record who is borrowing which book and when it is due back.</p>
        </div>

        <a href="{{ route('borrowings.index') }}" class="btn btn-soft">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5"></path>
                <path d="m12 19-7-7 7-7"></path>
            </svg>
            Borrowing log
        </a>
    </div>

    @if ($books->isEmpty())
        <div class="empty">
            <span class="empty-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    <path d="m9 13 6-6"></path>
                </svg>
            </span>
            <strong>Every book is out on loan</strong>
            <p>There are no copies available right now. Return a book or add more copies to continue.</p>
            <a href="{{ route('borrowings.index') }}">Return a book</a>
            &middot;
            <a href="{{ route('books.index') }}">Manage books</a>
        </div>
    @else
        <div class="form-layout">
            <form action="{{ route('borrowings.store') }}" method="POST" class="form-card">
                @csrf

                <div class="form-card-head">
                    <span class="stat-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 7l-2 5 3-1-2 5"></path>
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                        </svg>
                    </span>
                    <div>
                        <h2>Borrowing details</h2>
                        <p>Pick a book and let us know who is taking it home.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field field-full">
                        <label for="book_id">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                            </svg>
                            Book
                        </label>
                        <select
                            id="book_id"
                            name="book_id"
                            @class(['is-invalid' => $errors->has('book_id')])
                            required
                        >
                            <option value="">Select a book from the shelf</option>

                            @foreach ($books as $book)
                                <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>
                                    {{ $book->title }} &middot; {{ $book->copies_available }} {{ Str::plural('copy', $book->copies_available) }} available
                                </option>
                            @endforeach
                        </select>
                        @error('book_id')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="borrower_name">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="8" r="4"></circle>
                                <path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"></path>
                            </svg>
                            Borrower name
                        </label>
                        <input
                            type="text"
                            id="borrower_name"
                            name="borrower_name"
                            value="{{ old('borrower_name') }}"
                            placeholder="Full name"
                            @class(['is-invalid' => $errors->has('borrower_name')])
                            required
                        >
                        @error('borrower_name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="id_number">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="3"></rect>
                                <path d="M7 15h4M7 11h9"></path>
                            </svg>
                            ID number
                        </label>
                        <input
                            type="text"
                            id="id_number"
                            name="id_number"
                            value="{{ old('id_number') }}"
                            placeholder="e.g. ID-10001"
                            @class(['is-invalid' => $errors->has('id_number')])
                            required
                        >
                        @error('id_number')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="field field-full">
                        <label for="due_date">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="16" rx="3"></rect>
                                <path d="M8 3v4M16 3v4M3 11h18"></path>
                            </svg>
                            Due date
                        </label>
                        <input
                            type="date"
                            id="due_date"
                            name="due_date"
                            value="{{ old('due_date', now()->addDays(14)->format('Y-m-d')) }}"
                            @class(['is-invalid' => $errors->has('due_date')])
                            required
                        >
                        <span class="field-hint">Loans are usually set for two weeks.</span>
                        @error('due_date')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5"></path>
                        </svg>
                        Save borrowing
                    </button>
                    <a href="{{ route('borrowings.index') }}" class="btn">Cancel</a>
                </div>
            </form>

            <aside class="form-aside">
                <div class="tip-card mint">
                    <h3>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                        </svg>
                        On the shelf
                    </h3>
                    <ul class="tip-list">
                        <li><strong>{{ $books->count() }}</strong> {{ Str::plural('title', $books->count()) }} ready to lend.</li>
                        <li><strong>{{ $books->sum('copies_available') }}</strong> {{ Str::plural('copy', $books->sum('copies_available')) }} available in total.</li>
                    </ul>
                </div>

                <div class="tip-card">
                    <h3>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 18h6"></path>
                            <path d="M10 22h4"></path>
                            <path d="M12 2a7 7 0 0 0-4 12.7c.6.5 1 1.4 1 2.3h6c0-.9.4-1.8 1-2.3A7 7 0 0 0 12 2z"></path>
                        </svg>
                        A tiny reminder
                    </h3>
                    <p>A copy is deducted from the shelf as soon as the loan is saved, and restored the moment you mark it returned.</p>
                </div>
            </aside>
        </div>
    @endif
@endsection
