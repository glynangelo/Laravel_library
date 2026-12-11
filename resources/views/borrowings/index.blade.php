@extends('layouts.app')

@section('title', 'Borrowing log')

@section('content')
    <section class="page-hero">
        <div class="hero-copy">
            <span class="eyebrow">The loan desk</span>
            <h1>Every loan, <em>lovingly</em> tracked.</h1>
            <p class="hero-sub">
                Follow each book on its journey from the shelf to a reader and back again.
                Overdue loans are gently highlighted so nothing slips away.
            </p>

            <div class="hero-badges">
                <span class="hero-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7 17 17 7"></path>
                        <path d="M8 7h9v9"></path>
                    </svg>
                    {{ $stats['active'] }} on loan right now
                </span>
                <span class="hero-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 7v5l3 2"></path>
                    </svg>
                    {{ $stats['overdue'] }} overdue
                </span>
            </div>
        </div>

        <div class="hero-actions">
            <a href="{{ route('borrowings.create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14"></path>
                </svg>
                New borrowing
            </a>
        </div>
    </section>

    <div class="stat-grid">
        <div class="stat-card">
            <span class="stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M7 17 17 7"></path>
                    <path d="M8 7h9v9"></path>
                </svg>
            </span>
            <span>
                <span class="stat-value">{{ $stats['active'] }}</span>
                <span class="stat-label">Active loans</span>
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

        <div class="stat-card">
            <span class="stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 6 9 17l-5-5"></path>
                </svg>
            </span>
            <span>
                <span class="stat-value">{{ $stats['returned'] }}</span>
                <span class="stat-label">Returned</span>
            </span>
        </div>

        <div class="stat-card">
            <span class="stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 6h18"></path>
                    <path d="M7 12h14"></path>
                    <path d="M11 18h10"></path>
                </svg>
            </span>
            <span>
                <span class="stat-value">{{ $stats['total'] }}</span>
                <span class="stat-label">All records</span>
            </span>
        </div>
    </div>

    @if ($borrowings->isEmpty())
        <div class="empty">
            <span class="empty-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 6h18"></path>
                    <path d="M7 12h14"></path>
                    <path d="M11 18h10"></path>
                </svg>
            </span>
            <strong>A quiet loan desk</strong>
            <p>No borrowings recorded yet. The first reader is only a few clicks away.</p>
            <a href="{{ route('borrowings.create') }}">Record the first loan</a>
        </div>
    @else
        <div class="section-head">
            <div>
                <h2>Recent activity</h2>
                <p>{{ $borrowings->total() }} {{ Str::plural('record', $borrowings->total()) }} in the log.</p>
            </div>
        </div>

        <div class="loan-list">
            @foreach ($borrowings as $borrowing)
                @php($status = $borrowing->status)
                @php($initials = Str::upper(Str::of($borrowing->borrower_name)->explode(' ')->filter()->take(2)->map(fn ($part) => Str::substr($part, 0, 1))->implode('')))

                <article class="loan-card loan-{{ strtolower($status) }}">
                    <span class="loan-avatar" aria-hidden="true">{{ $initials ?: '?' }}</span>

                    <div class="loan-main">
                        <a href="{{ route('books.show', $borrowing->book) }}" class="loan-book">
                            {{ $borrowing->book->title }}
                        </a>
                        <p class="loan-borrower">
                            <strong>{{ $borrowing->borrower_name }}</strong>
                            &middot; ID {{ $borrowing->id_number ?? '—' }}
                        </p>
                    </div>

                    <div class="date-chips">
                        <div class="date-chip">
                            <span>Borrowed</span>
                            <strong>{{ $borrowing->borrowed_at?->format('M j, Y') ?? '—' }}</strong>
                        </div>
                        <div class="date-chip">
                            <span>Due</span>
                            <strong>{{ $borrowing->due_date?->format('M j, Y') ?? '—' }}</strong>
                        </div>
                    </div>

                    <div class="loan-status">
                        <span class="badge badge-{{ strtolower($status) }}">{{ $status }}</span>
                    </div>

                    <div class="loan-action">
                        @if ($borrowing->returned_at === null)
                            <form
                                action="{{ route('borrowings.return', $borrowing) }}"
                                method="POST"
                                onsubmit="return confirm('Mark this book as returned?');"
                            >
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-soft btn-sm">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5"></path>
                                    </svg>
                                    Mark returned
                                </button>
                            </form>
                        @else
                            <span class="returned-note">Returned {{ $borrowing->returned_at->format('M j, Y') }}</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        @if ($borrowings->hasPages())
            <nav class="pagination" aria-label="Borrowing pages">
                @if ($borrowings->onFirstPage())
                    <span class="disabled">&larr; Previous</span>
                @else
                    <a href="{{ $borrowings->previousPageUrl() }}">&larr; Previous</a>
                @endif

                <span>Page {{ $borrowings->currentPage() }} of {{ $borrowings->lastPage() }}</span>

                @if ($borrowings->hasMorePages())
                    <a href="{{ $borrowings->nextPageUrl() }}">Next &rarr;</a>
                @else
                    <span class="disabled">Next &rarr;</span>
                @endif
            </nav>
        @endif
    @endif
@endsection
