@extends('layouts.app')

@section('title', $book->title)

@section('content')
    @php($cover = $book->id % 5)
    @php($activeLoans = $book->borrowings->whereNull('returned_at')->count())
    @php($totalLoans = $book->borrowings->count())

    <div class="detail-grid">
        <div class="detail-cover cover-{{ $cover }}">
            <span class="book-initial" aria-hidden="true">{{ Str::upper(Str::substr($book->title, 0, 1)) }}</span>
            <span class="detail-cover-title">{{ $book->title }}</span>
            <span class="detail-cover-author">{{ $book->author ?? 'Unknown author' }}</span>
        </div>

        <div class="detail-panel">
            <span class="eyebrow">Book details</span>
            <h1>{{ $book->title }}</h1>

            <div class="meta-chips">
                <span class="meta-chip">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"></path>
                    </svg>
                    {{ $book->author ?? 'Unknown author' }}
                </span>

                <span class="meta-chip">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m12 3 9 5-9 5-9-5 9-5z"></path>
                        <path d="m3 13 9 5 9-5"></path>
                    </svg>
                    {{ $book->copies_available }} {{ Str::plural('copy', $book->copies_available) }} available
                </span>

                <span class="meta-chip">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7 17 17 7"></path>
                        <path d="M8 7h9v9"></path>
                    </svg>
                    {{ $activeLoans }} active {{ Str::plural('loan', $activeLoans) }}
                </span>

                <span class="meta-chip">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 6h18"></path>
                        <path d="M7 12h14"></path>
                        <path d="M11 18h10"></path>
                    </svg>
                    {{ $totalLoans }} {{ Str::plural('borrowing', $totalLoans) }} recorded
                </span>
            </div>

            <div class="detail-actions">
                <a href="{{ route('books.edit', $book) }}" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 20h9"></path>
                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"></path>
                    </svg>
                    Edit book
                </a>

                <a href="{{ route('borrowings.create') }}" class="btn btn-soft">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 7l-2 5 3-1-2 5"></path>
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    Lend this book
                </a>

                <form
                    action="{{ route('books.destroy', $book) }}"
                    method="POST"
                    onsubmit="return confirm('Delete this book?');"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 6h18"></path>
                            <path d="M8 6V4h8v2"></path>
                            <path d="M19 6l-1 14H6L5 6"></path>
                        </svg>
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="section-head">
        <div>
            <h2>Borrowing history</h2>
            <p>Every reader who has taken this book home.</p>
        </div>

        <a href="{{ route('borrowings.index') }}" class="btn btn-sm">Full borrowing log</a>
    </div>

    @if ($book->borrowings->isEmpty())
        <div class="empty">
            <span class="empty-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 6h18"></path>
                    <path d="M7 12h14"></path>
                    <path d="M11 18h10"></path>
                </svg>
            </span>
            <strong>A brand new chapter</strong>
            <p>No borrowings recorded for this book yet. Once it goes out, the story shows up here.</p>
            <a href="{{ route('borrowings.create') }}">Record the first borrowing</a>
        </div>
    @else
        <div class="timeline">
            @foreach ($book->borrowings as $borrowing)
                @php($status = $borrowing->status)
                @php($isOverdue = $status === 'Overdue')
                @php($isReturned = $status === 'Returned')

                <article @class(['timeline-item', 'is-overdue' => $isOverdue, 'is-returned' => $isReturned])>
                    <div class="timeline-top">
                        <span class="timeline-borrower">{{ $borrowing->borrower_name }}</span>
                        <span class="badge badge-{{ strtolower($status) }}">{{ $status }}</span>
                    </div>

                    <div class="timeline-meta">
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="16" rx="3"></rect>
                                <path d="M8 3v4M16 3v4M3 11h18"></path>
                            </svg>
                            Borrowed {{ $borrowing->borrowed_at?->format('M j, Y') ?? '—' }}
                        </span>

                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 7v5l3 2"></path>
                            </svg>
                            Due {{ $borrowing->due_date?->format('M j, Y') ?? '—' }}
                        </span>

                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="4" y="4" width="16" height="16" rx="3"></rect>
                                <path d="M9 9h6v6H9z"></path>
                            </svg>
                            ID {{ $borrowing->id_number ?? '—' }}
                        </span>

                        @if ($borrowing->returned_at)
                            <span class="returned">Returned {{ $borrowing->returned_at->format('M j, Y') }}</span>
                        @else
                            <span class="out">Still with the reader</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    <a href="{{ route('books.index') }}" class="back-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M19 12H5"></path>
            <path d="m12 19-7-7 7-7"></path>
        </svg>
        Back to books
    </a>
@endsection
