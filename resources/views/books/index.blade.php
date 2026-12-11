@extends('layouts.app')

@section('title', 'Books')

@section('content')
    <section class="page-hero">
        <div class="hero-copy">
            <span class="eyebrow">The collection</span>
            <h1>Every book has a <em>little story</em> to tell.</h1>
            <p class="hero-sub">
                Browse the shelves, keep an eye on availability, and make room for the next
                great read. Your whole collection lives right here.
            </p>

            <div class="hero-badges">
                <span class="hero-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    {{ $stats['titles'] }} {{ Str::plural('title', $stats['titles']) }}
                </span>
                <span class="hero-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3v18"></path>
                        <path d="M5 7h14"></path>
                        <path d="M5 17h14"></path>
                    </svg>
                    {{ $stats['copies'] }} {{ Str::plural('copy', $stats['copies']) }} on the shelf
                </span>
            </div>
        </div>

        <div class="hero-actions">
            <a href="{{ route('books.create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14"></path>
                </svg>
                Add a book
            </a>
        </div>
    </section>

    <div class="stat-grid">
        <div class="stat-card">
            <span class="stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
            </span>
            <span>
                <span class="stat-value">{{ $stats['titles'] }}</span>
                <span class="stat-label">Book titles</span>
            </span>
        </div>

        <div class="stat-card">
            <span class="stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 3 9 5-9 5-9-5 9-5z"></path>
                    <path d="m3 13 9 5 9-5"></path>
                </svg>
            </span>
            <span>
                <span class="stat-value">{{ $stats['copies'] }}</span>
                <span class="stat-label">Copies available</span>
            </span>
        </div>

        <div class="stat-card">
            <span class="stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M7 17 17 7"></path>
                    <path d="M8 7h9v9"></path>
                </svg>
            </span>
            <span>
                <span class="stat-value">{{ $stats['onLoan'] }}</span>
                <span class="stat-label">On loan</span>
            </span>
        </div>

        <div class="stat-card">
            <span class="stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="M12 7v5l3 2"></path>
                </svg>
            </span>
            <span>
                <span class="stat-value">{{ $stats['overdue'] }}</span>
                <span class="stat-label">Overdue</span>
            </span>
        </div>
    </div>

    @if ($books->isEmpty())
        <div class="empty">
            <span class="empty-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    <path d="M9 7h7M9 11h5"></path>
                </svg>
            </span>
            <strong>The shelves are waiting</strong>
            <p>No books yet. Add the very first one and start the collection.</p>
            <a href="{{ route('books.create') }}">Add the first book</a>
        </div>
    @else
        <div class="section-head">
            <div>
                <h2>On the shelves</h2>
                <p>{{ $books->total() }} {{ Str::plural('book', $books->total()) }} in the collection.</p>
            </div>
        </div>

        <div class="book-grid">
            @foreach ($books as $book)
                @php($cover = $loop->index % 5)
                <article class="book-card">
                    <div class="book-cover cover-{{ $cover }}">
                        <span class="book-spine" aria-hidden="true"></span>
                        <span class="book-cover-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                            </svg>
                        </span>
                        <span class="book-initial" aria-hidden="true">{{ Str::upper(Str::substr($book->title, 0, 1)) }}</span>
                        <span class="book-cover-caption">Lumina</span>
                    </div>

                    <div class="book-body">
                        <h3 class="book-title">
                            <a href="{{ route('books.show', $book) }}">{{ $book->title }}</a>
                        </h3>
                        <p class="book-author">{{ $book->author ?? 'Unknown author' }}</p>
                    </div>

                    <div class="book-footer">
                        <span @class(['availability', 'out' => $book->copies_available < 1])>
                            @if ($book->copies_available > 0)
                                {{ $book->copies_available }} {{ Str::plural('copy', $book->copies_available) }} available
                            @else
                                All copies out
                            @endif
                        </span>

                        <div class="card-actions">
                            <a href="{{ route('books.show', $book) }}" class="btn btn-soft btn-sm" aria-label="View {{ $book->title }}">
                                View
                            </a>
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-sm" aria-label="Edit {{ $book->title }}">
                                Edit
                            </a>
                            <form
                                action="{{ route('books.destroy', $book) }}"
                                method="POST"
                                onsubmit="return confirm('Delete this book?');"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-icon" aria-label="Delete {{ $book->title }}" title="Delete">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 6h18"></path>
                                        <path d="M8 6V4h8v2"></path>
                                        <path d="M19 6l-1 14H6L5 6"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if ($books->hasPages())
            <nav class="pagination" aria-label="Book pages">
                @if ($books->onFirstPage())
                    <span class="disabled">&larr; Previous</span>
                @else
                    <a href="{{ $books->previousPageUrl() }}">&larr; Previous</a>
                @endif

                <span>Page {{ $books->currentPage() }} of {{ $books->lastPage() }}</span>

                @if ($books->hasMorePages())
                    <a href="{{ $books->nextPageUrl() }}">Next &rarr;</a>
                @else
                    <span class="disabled">Next &rarr;</span>
                @endif
            </nav>
        @endif
    @endif
@endsection
