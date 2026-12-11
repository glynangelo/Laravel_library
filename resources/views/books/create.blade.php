@extends('layouts.app')

@section('title', 'Add book')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">New arrival</span>
            <h1>Add a book to the shelves</h1>
            <p class="muted">A few details and it will be ready to borrow in no time.</p>
        </div>

        <a href="{{ route('books.index') }}" class="btn btn-soft">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5"></path>
                <path d="m12 19-7-7 7-7"></path>
            </svg>
            Back to books
        </a>
    </div>

    <div class="form-layout">
        <form action="{{ route('books.store') }}" method="POST" class="form-card">
            @csrf

            <div class="form-card-head">
                <span class="stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                </span>
                <div>
                    <h2>Book details</h2>
                    <p>Tell us a little about this title.</p>
                </div>
            </div>

            <div class="form-grid">
                <div class="field field-full">
                    <label for="title">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                        </svg>
                        Title
                    </label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title') }}"
                        placeholder="e.g. The Little Paris Bookshop"
                        @class(['is-invalid' => $errors->has('title')])
                        required
                        autofocus
                    >
                    @error('title')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="author">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8" r="4"></circle>
                            <path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"></path>
                        </svg>
                        Author
                    </label>
                    <input
                        type="text"
                        id="author"
                        name="author"
                        value="{{ old('author') }}"
                        placeholder="Who wrote it?"
                        @class(['is-invalid' => $errors->has('author')])
                    >
                    @error('author')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="copies_available">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m12 3 9 5-9 5-9-5 9-5z"></path>
                            <path d="m3 13 9 5 9-5"></path>
                        </svg>
                        Copies available
                    </label>
                    <input
                        type="number"
                        id="copies_available"
                        name="copies_available"
                        value="{{ old('copies_available', 1) }}"
                        @class(['is-invalid' => $errors->has('copies_available')])
                        min="0"
                        required
                    >
                    <span class="field-hint">How many copies are on the shelf right now?</span>
                    @error('copies_available')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 6 9 17l-5-5"></path>
                    </svg>
                    Save book
                </button>
                <a href="{{ route('books.index') }}" class="btn">Cancel</a>
            </div>
        </form>

        <aside class="form-aside">
            <div class="tip-card">
                <h3>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 18h6"></path>
                        <path d="M10 22h4"></path>
                        <path d="M12 2a7 7 0 0 0-4 12.7c.6.5 1 1.4 1 2.3h6c0-.9.4-1.8 1-2.3A7 7 0 0 0 12 2z"></path>
                    </svg>
                    A helpful tip
                </h3>
                <p>Only the title is essential. Add the author and number of copies whenever you have them handy.</p>
            </div>

            <div class="tip-card mint">
                <h3>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    What happens next?
                </h3>
                <ul class="tip-list">
                    <li>The book appears in your collection right away.</li>
                    <li>You can record a borrowing from the loan desk.</li>
                    <li>Copies update automatically when books come back.</li>
                </ul>
            </div>
        </aside>
    </div>
@endsection
