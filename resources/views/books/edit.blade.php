@extends('layouts.app')

@section('title', 'Edit book')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Tidy the shelves</span>
            <h1>Edit &ldquo;{{ $book->title }}&rdquo;</h1>
            <p class="muted">Update the details below and save your changes.</p>
        </div>

        <a href="{{ route('books.show', $book) }}" class="btn btn-soft">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5"></path>
                <path d="m12 19-7-7 7-7"></path>
            </svg>
            Back to book
        </a>
    </div>

    <div class="form-layout">
        <form action="{{ route('books.update', $book) }}" method="POST" class="form-card">
            @csrf
            @method('PUT')

            <div class="form-card-head">
                <span class="stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 20h9"></path>
                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"></path>
                    </svg>
                </span>
                <div>
                    <h2>Book details</h2>
                    <p>Keep the collection accurate and up to date.</p>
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
                        value="{{ old('title', $book->title) }}"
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
                        value="{{ old('author', $book->author) }}"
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
                        value="{{ old('copies_available', $book->copies_available) }}"
                        @class(['is-invalid' => $errors->has('copies_available')])
                        min="0"
                        required
                    >
                    <span class="field-hint">Adjust this if copies were added or removed.</span>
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
                    Update book
                </button>
                <a href="{{ route('books.show', $book) }}" class="btn">Cancel</a>
            </div>
        </form>

        <aside class="form-aside">
            <div class="tip-card peach">
                <h3>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 8h.01M11 12h1v4h1"></path>
                    </svg>
                    Good to know
                </h3>
                <p>Changing the copy count here overrides the automatic updates. Use it only to correct the shelf total.</p>
            </div>

            <div class="tip-card butter">
                <h3>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3v18"></path>
                        <path d="M5 7h14"></path>
                        <path d="M5 17h14"></path>
                    </svg>
                    Current status
                </h3>
                @php($activeLoans = $book->borrowings()->whereNull('returned_at')->count())
                <ul class="tip-list">
                    <li><strong>{{ $book->copies_available }}</strong> {{ Str::plural('copy', $book->copies_available) }} currently available.</li>
                    <li>{{ $activeLoans }} active {{ Str::plural('loan', $activeLoans) }}.</li>
                </ul>
            </div>
        </aside>
    </div>
@endsection
