@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
    <section class="landing-hero">
        <div class="landing-copy">
            <span class="eyebrow">A cozy corner for every reader</span>
            <h1>Where stories find their <em>perfect shelf.</em></h1>
            <p>
                Lumina Library keeps your collection warm and welcoming. Browse the shelves,
                send a book home with a reader, and welcome it back with a single click.
            </p>

            <div class="hero-actions">
                <a href="{{ route('books.index') }}" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    Browse the collection
                </a>
                <a href="{{ route('borrowings.create') }}" class="btn btn-soft">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 7l-2 5 3-1-2 5"></path>
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    Record a borrowing
                </a>
            </div>

            <div class="hero-badges">
                <span class="hero-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 6 9 17l-5-5"></path>
                    </svg>
                    Soft, simple tracking
                </span>
                <span class="hero-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 7v5l3 2"></path>
                    </svg>
                    Friendly due-date reminders
                </span>
            </div>
        </div>

        <div class="landing-art" aria-hidden="true">
            <div class="book-stack">
                <div class="stack-book one"><span>L</span></div>
                <div class="stack-book two"><span>i</span></div>
                <div class="stack-book three"><span>b</span></div>

                <svg class="sparkle s1" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2l1.8 6.2L20 10l-6.2 1.8L12 18l-1.8-6.2L4 10l6.2-1.8z"></path>
                </svg>
                <svg class="sparkle s2" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2l1.8 6.2L20 10l-6.2 1.8L12 18l-1.8-6.2L4 10l6.2-1.8z"></path>
                </svg>
                <svg class="sparkle s3" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2l1.8 6.2L20 10l-6.2 1.8L12 18l-1.8-6.2L4 10l6.2-1.8z"></path>
                </svg>
            </div>
        </div>
    </section>

    <section class="feature-grid" aria-label="Library features">
        <article class="feature-card">
            <span class="feature-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    <path d="M9 7h7M9 11h5"></path>
                </svg>
            </span>
            <h3>A shelf for every story</h3>
            <p>Keep titles, authors, and copy counts together in one gentle, easy-to-browse collection.</p>
        </article>

        <article class="feature-card">
            <span class="feature-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 7l-2 5 3-1-2 5"></path>
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
            </span>
            <h3>Loans without the fuss</h3>
            <p>Record a borrowing in seconds. Copies update on their own when a book leaves and returns.</p>
        </article>

        <article class="feature-card">
            <span class="feature-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="M12 7v5l3 2"></path>
                </svg>
            </span>
            <h3>Never miss a due date</h3>
            <p>Overdue loans glow softly in the log, so you can spot them at a glance and follow up kindly.</p>
        </article>
    </section>

    <section class="section-band">
        <div class="section-head">
            <div>
                <span class="eyebrow">How it works</span>
                <h2>Three small steps, one happy library</h2>
            </div>
        </div>

        <div class="steps">
            <article class="step">
                <span class="step-number">1</span>
                <h3>Build the shelves</h3>
                <p>Add each title with its author and the number of copies you keep on hand.</p>
            </article>

            <article class="step">
                <span class="step-number">2</span>
                <h3>Lend with a click</h3>
                <p>Choose a book, pop in the reader&rsquo;s name and ID, then set a due date.</p>
            </article>

            <article class="step">
                <span class="step-number">3</span>
                <h3>Welcome it home</h3>
                <p>Mark the loan returned and the copy slides right back onto the shelf.</p>
            </article>
        </div>
    </section>

    <section class="cta-band">
        <div>
            <h2>Ready to open the doors?</h2>
            <p>Start with the collection, or head straight to the loan desk.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('books.index') }}" class="btn btn-primary">Browse books</a>
            <a href="{{ route('books.create') }}" class="btn">Add a book</a>
        </div>
    </section>
@endsection
