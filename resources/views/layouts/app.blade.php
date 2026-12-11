<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Library') &mdash; {{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Nunito:wght@400;500;600;700;800&display=swap"
            rel="stylesheet"
        >

        <style>
            :root {
                --cream: #fffaf6;
                --paper: #fffdfb;
                --ink: #3f3555;
                --ink-soft: #574c6d;
                --muted: #776b8b;
                --line: rgba(126, 101, 168, 0.16);
                --line-strong: rgba(126, 101, 168, 0.28);
                --card: rgba(255, 255, 255, 0.86);

                --lavender: #ece6ff;
                --lavender-soft: #f5f0ff;
                --lavender-strong: #6550c4;
                --peach: #ffe8dc;
                --peach-soft: #fff2ea;
                --peach-strong: #b55e3c;
                --mint: #ddf6ea;
                --mint-soft: #edfbf4;
                --mint-strong: #2f7d5c;
                --butter: #fff2cc;
                --butter-soft: #fff9e7;
                --butter-strong: #8f6414;
                --blush: #ffe2ec;
                --blush-soft: #fff0f5;
                --blush-strong: #b04f75;

                --shadow-soft: 0 20px 40px -28px rgba(92, 66, 140, 0.45);
                --shadow-lifted: 0 28px 60px -30px rgba(92, 66, 140, 0.55);
                --radius-xl: 28px;
                --radius-lg: 22px;
                --radius-md: 16px;
                --radius-sm: 12px;

                --font-display: "Fraunces", "Iowan Old Style", Georgia, "Times New Roman", serif;
                --font-body: "Nunito", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            }

            * {
                box-sizing: border-box;
            }

            html {
                scroll-behavior: smooth;
            }

            body {
                margin: 0;
                padding: 0;
                min-height: 100vh;
                background:
                    radial-gradient(60rem 42rem at 6% -12%, #f1e8ff 0%, transparent 58%),
                    radial-gradient(52rem 38rem at 102% -6%, #ffe7de 0%, transparent 55%),
                    radial-gradient(46rem 34rem at 50% 112%, #e3f8ee 0%, transparent 60%),
                    var(--cream);
                color: var(--ink);
                font-family: var(--font-body);
                font-size: 16px;
                line-height: 1.6;
                -webkit-font-smoothing: antialiased;
            }

            body::before {
                content: "";
                position: fixed;
                inset: 0;
                z-index: -1;
                pointer-events: none;
                background-image: radial-gradient(rgba(124, 102, 216, 0.13) 1px, transparent 1px);
                background-size: 26px 26px;
                mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.5), transparent 70%);
                -webkit-mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.5), transparent 70%);
            }

            .bg-orb {
                position: fixed;
                z-index: -1;
                border-radius: 50%;
                filter: blur(70px);
                opacity: 0.5;
                pointer-events: none;
                animation: orb-float 16s ease-in-out infinite;
            }

            .bg-orb.one {
                width: 26rem;
                height: 26rem;
                top: 8%;
                right: -10rem;
                background: #ffc9dc;
            }

            .bg-orb.two {
                width: 22rem;
                height: 22rem;
                bottom: 4%;
                left: -8rem;
                background: #c9f0df;
                animation-delay: -6s;
            }

            .bg-orb.three {
                width: 18rem;
                height: 18rem;
                top: 48%;
                left: 42%;
                background: #ffe9b5;
                opacity: 0.32;
                animation-delay: -11s;
            }

            @keyframes orb-float {
                0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
                50% { transform: translate3d(0, -22px, 0) scale(1.06); }
            }

            a {
                color: var(--ink);
                text-decoration: none;
                transition: color 0.18s ease;
            }

            a:hover {
                color: var(--lavender-strong);
            }

            h1, h2, h3, .brand-name {
                font-family: var(--font-display);
                font-weight: 600;
                letter-spacing: -0.02em;
                line-height: 1.12;
            }

            h1 {
                margin: 0;
                font-size: clamp(2rem, 4.4vw, 3rem);
            }

            h2 {
                margin: 0 0 1.1rem;
                font-size: clamp(1.35rem, 2.3vw, 1.7rem);
            }

            p {
                margin: 0;
            }

            /* ---------- Header ---------- */
            .site-header {
                position: sticky;
                top: 0;
                z-index: 50;
                background: rgba(255, 250, 246, 0.82);
                backdrop-filter: blur(18px);
                -webkit-backdrop-filter: blur(18px);
                border-bottom: 1px solid rgba(126, 101, 168, 0.12);
            }

            .header-inner {
                max-width: 76rem;
                margin: 0 auto;
                padding: 0.9rem 1.5rem;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1.25rem;
                flex-wrap: wrap;
            }

            .brand {
                display: inline-flex;
                align-items: center;
                gap: 0.7rem;
                text-decoration: none;
            }

            .brand:hover {
                text-decoration: none;
            }

            .brand-mark {
                width: 48px;
                height: 48px;
                display: grid;
                place-items: center;
                border-radius: 16px;
                background: linear-gradient(140deg, #a992f5 0%, #f5a8c4 55%, #ffd2a8 100%);
                color: #fff;
                box-shadow: 0 12px 24px -12px rgba(124, 102, 216, 0.75);
                flex: 0 0 auto;
            }

            .brand-mark svg {
                width: 24px;
                height: 24px;
            }

            .brand-name {
                display: block;
                font-size: 1.15rem;
                color: var(--ink);
            }

            .brand-tagline {
                display: block;
                font-size: 0.7rem;
                font-weight: 700;
                letter-spacing: 0.13em;
                text-transform: uppercase;
                color: var(--muted);
                margin-top: 0.1rem;
            }

            .nav-links {
                display: flex;
                align-items: center;
                gap: 0.3rem;
                flex-wrap: wrap;
            }

            .nav-link {
                display: inline-flex;
                align-items: center;
                gap: 0.45rem;
                padding: 0.5rem 0.9rem;
                border-radius: 999px;
                font-size: 0.9rem;
                font-weight: 700;
                color: var(--ink-soft);
                border: 1px solid transparent;
                transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease, transform 0.18s ease;
            }

            .nav-link svg {
                width: 16px;
                height: 16px;
                opacity: 0.75;
            }

            .nav-link:hover {
                background: #fff;
                border-color: var(--line);
                text-decoration: none;
                transform: translateY(-1px);
            }

            .nav-link.active {
                background: linear-gradient(135deg, var(--lavender) 0%, var(--blush-soft) 100%);
                border-color: rgba(124, 102, 216, 0.2);
                color: var(--lavender-strong);
                box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.5);
            }

            .nav-link.active svg {
                opacity: 1;
            }

            /* ---------- Main shell ---------- */
            main {
                max-width: 76rem;
                margin: 0 auto;
                padding: 2.5rem 1.5rem 5rem;
                animation: fade-up 0.55s ease both;
            }

            @keyframes fade-up {
                from { opacity: 0; transform: translateY(14px); }
                to { opacity: 1; transform: translateY(0); }
            }

            .page-head {
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                gap: 1.5rem;
                flex-wrap: wrap;
                margin-bottom: 1.75rem;
            }

            .page-head .muted {
                margin-top: 0.4rem;
            }

            .muted {
                color: var(--muted);
                font-size: 0.95rem;
            }

            .eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 0.45rem;
                padding: 0.3rem 0.75rem;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.7);
                border: 1px solid var(--line);
                font-size: 0.72rem;
                font-weight: 800;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                color: var(--lavender-strong);
                margin-bottom: 0.85rem;
            }

            .eyebrow::before {
                content: "";
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: linear-gradient(135deg, #a992f5, #f5a8c4);
            }

            /* ---------- Hero banner ---------- */
            .page-hero {
                position: relative;
                overflow: hidden;
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                gap: 1.5rem;
                flex-wrap: wrap;
                padding: 2.2rem 2.25rem;
                margin-bottom: 1.75rem;
                border-radius: var(--radius-xl);
                border: 1px solid rgba(255, 255, 255, 0.7);
                background:
                    radial-gradient(24rem 16rem at 92% 0%, rgba(255, 214, 176, 0.9) 0%, transparent 60%),
                    radial-gradient(20rem 14rem at 4% 100%, rgba(211, 241, 228, 0.9) 0%, transparent 62%),
                    linear-gradient(135deg, #f3ecff 0%, #ffeaf1 58%, #fff6e6 100%);
                box-shadow: var(--shadow-soft);
            }

            .page-hero::before,
            .page-hero::after {
                content: "";
                position: absolute;
                border-radius: 50%;
                border: 22px solid rgba(255, 255, 255, 0.35);
                pointer-events: none;
            }

            .page-hero::before {
                width: 190px;
                height: 190px;
                top: -95px;
                right: 12%;
            }

            .page-hero::after {
                width: 120px;
                height: 120px;
                bottom: -70px;
                right: 2%;
                border-width: 16px;
            }

            .hero-copy {
                position: relative;
                z-index: 1;
                max-width: 42rem;
            }

            .hero-copy h1 em {
                font-style: italic;
                color: var(--lavender-strong);
            }

            .hero-sub {
                margin-top: 0.7rem;
                max-width: 36rem;
                color: var(--ink-soft);
                font-size: 1.02rem;
            }

            .hero-actions {
                position: relative;
                z-index: 1;
                display: flex;
                align-items: center;
                gap: 0.6rem;
                flex-wrap: wrap;
            }

            .hero-badges {
                display: flex;
                gap: 0.5rem;
                flex-wrap: wrap;
                margin-top: 1.2rem;
            }

            .hero-badge {
                display: inline-flex;
                align-items: center;
                gap: 0.4rem;
                padding: 0.38rem 0.8rem;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.72);
                border: 1px solid rgba(255, 255, 255, 0.8);
                font-size: 0.8rem;
                font-weight: 700;
                color: var(--ink-soft);
                box-shadow: 0 8px 18px -14px rgba(92, 66, 140, 0.5);
            }

            .hero-badge svg {
                width: 15px;
                height: 15px;
                color: var(--lavender-strong);
            }

            /* ---------- Buttons ---------- */
            .btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.45rem;
                padding: 0.68rem 1.2rem;
                border: 1px solid var(--line);
                border-radius: 999px;
                background: #fff;
                color: var(--ink);
                font: inherit;
                font-size: 0.9rem;
                font-weight: 700;
                line-height: 1.2;
                cursor: pointer;
                text-decoration: none;
                box-shadow: 0 10px 20px -18px rgba(92, 66, 140, 0.8);
                transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease, border-color 0.18s ease;
                white-space: nowrap;
            }

            .btn svg {
                width: 16px;
                height: 16px;
            }

            .btn:hover {
                text-decoration: none;
                transform: translateY(-2px);
                border-color: var(--line-strong);
                box-shadow: 0 16px 26px -18px rgba(92, 66, 140, 0.75);
            }

            .btn:active {
                transform: translateY(0);
            }

            .btn-primary {
                background: linear-gradient(135deg, #9a83ee 0%, #e58bb4 100%);
                border-color: transparent;
                color: #fff;
                box-shadow: 0 16px 30px -16px rgba(124, 102, 216, 0.9);
            }

            .btn-primary:hover {
                background: linear-gradient(135deg, #8d74ea 0%, #dc7daa 100%);
                color: #fff;
            }

            .btn-soft {
                background: var(--lavender-soft);
                border-color: rgba(124, 102, 216, 0.18);
                color: var(--lavender-strong);
            }

            .btn-soft:hover {
                background: var(--lavender);
                color: #5f49c0;
            }

            .btn-danger {
                background: #fff1f1;
                border-color: rgba(200, 93, 93, 0.24);
                color: #b84545;
            }

            .btn-danger:hover {
                background: #ffe5e5;
                color: #a13434;
            }

            .btn-sm {
                padding: 0.42rem 0.85rem;
                font-size: 0.8rem;
            }

            .btn-icon {
                padding: 0.5rem;
                width: 38px;
                height: 38px;
                border-radius: 12px;
            }

            /* ---------- Stats ---------- */
            .stat-grid {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 1rem;
                margin-bottom: 1.75rem;
            }

            .stat-grid.three {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .stat-card {
                display: flex;
                align-items: center;
                gap: 0.9rem;
                padding: 1rem 1.1rem;
                border-radius: var(--radius-lg);
                background: var(--card);
                border: 1px solid var(--line);
                box-shadow: var(--shadow-soft);
                backdrop-filter: blur(8px);
            }

            .stat-icon {
                width: 46px;
                height: 46px;
                flex: 0 0 auto;
                display: grid;
                place-items: center;
                border-radius: 15px;
                background: var(--lavender);
                color: var(--lavender-strong);
            }

            .stat-icon svg {
                width: 22px;
                height: 22px;
            }

            .stat-card:nth-child(2) .stat-icon {
                background: var(--peach);
                color: var(--peach-strong);
            }

            .stat-card:nth-child(3) .stat-icon {
                background: var(--mint);
                color: var(--mint-strong);
            }

            .stat-card:nth-child(4) .stat-icon {
                background: var(--butter);
                color: var(--butter-strong);
            }

            .stat-value {
                display: block;
                font-family: var(--font-display);
                font-size: 1.55rem;
                font-weight: 600;
                line-height: 1.1;
                color: var(--ink);
            }

            .stat-label {
                display: block;
                font-size: 0.76rem;
                font-weight: 700;
                letter-spacing: 0.04em;
                color: var(--muted);
                text-transform: uppercase;
            }

            /* ---------- Panels / sections ---------- */
            .card-panel {
                background: var(--card);
                border: 1px solid var(--line);
                border-radius: var(--radius-xl);
                box-shadow: var(--shadow-soft);
                backdrop-filter: blur(8px);
                padding: 1.75rem;
            }

            .section-band {
                margin-top: 2.5rem;
            }

            .section-head {
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                gap: 1rem;
                flex-wrap: wrap;
                margin-bottom: 1.25rem;
            }

            .section-head h2 {
                margin: 0;
            }

            .section-head p {
                color: var(--muted);
                font-size: 0.95rem;
                margin-top: 0.35rem;
            }

            /* ---------- Book grid ---------- */
            .book-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
                gap: 1.25rem;
            }

            .book-card {
                position: relative;
                display: flex;
                flex-direction: column;
                gap: 0.85rem;
                padding: 0.85rem;
                border-radius: var(--radius-lg);
                border: 1px solid var(--line);
                background: var(--card);
                box-shadow: var(--shadow-soft);
                transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            }

            .book-card:hover {
                transform: translateY(-4px);
                border-color: rgba(124, 102, 216, 0.28);
                box-shadow: var(--shadow-lifted);
            }

            .book-cover {
                --cover-ink: #4c3c82;
                position: relative;
                height: 148px;
                border-radius: var(--radius-md);
                padding: 1rem;
                overflow: hidden;
                display: flex;
                align-items: flex-end;
                background: linear-gradient(135deg, #e4dbff 0%, #c4b0f7 100%);
                color: var(--cover-ink);
            }

            .book-cover.cover-1 {
                --cover-ink: #8a4428;
                background: linear-gradient(135deg, #ffe6d8 0%, #ffbfa4 100%);
            }

            .book-cover.cover-2 {
                --cover-ink: #1f6b4d;
                background: linear-gradient(135deg, #d9f7eb 0%, #a3e2c7 100%);
            }

            .book-cover.cover-3 {
                --cover-ink: #7c5814;
                background: linear-gradient(135deg, #fff4cd 0%, #f8d785 100%);
            }

            .book-cover.cover-4 {
                --cover-ink: #903a60;
                background: linear-gradient(135deg, #ffe0eb 0%, #f8b4cb 100%);
            }

            .book-cover::before {
                content: "";
                position: absolute;
                width: 150px;
                height: 150px;
                top: -72px;
                right: -52px;
                border-radius: 50%;
                border: 20px solid rgba(255, 255, 255, 0.42);
            }

            .book-cover::after {
                content: "";
                position: absolute;
                width: 90px;
                height: 90px;
                bottom: -52px;
                left: -28px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.3);
            }

            .book-spine {
                position: absolute;
                top: 14px;
                bottom: 14px;
                left: 14px;
                width: 6px;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.62);
            }

            .book-cover-icon {
                position: absolute;
                top: 14px;
                right: 16px;
                opacity: 0.55;
            }

            .book-cover-icon svg {
                width: 26px;
                height: 26px;
            }

            .book-initial {
                position: relative;
                z-index: 1;
                font-family: var(--font-display);
                font-size: 3.4rem;
                line-height: 0.9;
                font-weight: 600;
                opacity: 0.9;
            }

            .book-cover-caption {
                position: absolute;
                right: 16px;
                bottom: 14px;
                font-size: 0.6rem;
                font-weight: 800;
                letter-spacing: 0.2em;
                text-transform: uppercase;
                opacity: 0.65;
            }

            .book-body {
                display: flex;
                flex-direction: column;
                gap: 0.2rem;
                padding: 0 0.25rem;
                flex: 1;
            }

            .book-title {
                font-family: var(--font-display);
                font-size: 1.12rem;
                font-weight: 600;
                line-height: 1.2;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .book-title a:hover {
                color: var(--lavender-strong);
            }

            .book-author {
                font-size: 0.86rem;
                color: var(--muted);
            }

            .book-footer {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.6rem;
                padding: 0.7rem 0.25rem 0.15rem;
                border-top: 1px dashed var(--line);
            }

            .availability {
                display: inline-flex;
                align-items: center;
                gap: 0.35rem;
                font-size: 0.76rem;
                font-weight: 800;
                color: var(--mint-strong);
            }

            .availability::before {
                content: "";
                width: 7px;
                height: 7px;
                border-radius: 50%;
                background: currentColor;
            }

            .availability.out {
                color: var(--peach-strong);
            }

            .card-actions {
                display: flex;
                align-items: center;
                gap: 0.35rem;
            }

            .card-actions form {
                margin: 0;
            }

            /* ---------- Badges ---------- */
            .badge {
                display: inline-flex;
                align-items: center;
                gap: 0.35rem;
                padding: 0.25rem 0.65rem;
                border-radius: 999px;
                font-size: 0.72rem;
                font-weight: 800;
                letter-spacing: 0.04em;
                text-transform: uppercase;
                white-space: nowrap;
            }

            .badge::before {
                content: "";
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: currentColor;
            }

            .badge-borrowed {
                background: var(--lavender);
                color: #5f49c0;
            }

            .badge-overdue {
                background: #ffe6e2;
                color: #bb4a3d;
            }

            .badge-returned {
                background: var(--mint);
                color: var(--mint-strong);
            }

            .returned {
                color: var(--mint-strong);
                font-weight: 700;
            }

            .out {
                color: var(--peach-strong);
                font-weight: 700;
            }

            /* ---------- Borrowing cards ---------- */
            .loan-list {
                display: flex;
                flex-direction: column;
                gap: 0.9rem;
            }

            .loan-card {
                --loan-accent: #b3a0f0;
                position: relative;
                display: grid;
                grid-template-columns: auto minmax(0, 1.5fr) minmax(0, 1fr) auto auto;
                align-items: center;
                gap: 1rem;
                padding: 1rem 1.25rem 1rem 1.5rem;
                border-radius: var(--radius-lg);
                border: 1px solid var(--line);
                background: var(--card);
                box-shadow: var(--shadow-soft);
                transition: transform 0.18s ease, box-shadow 0.18s ease;
            }

            .loan-card:hover {
                transform: translateY(-2px);
                box-shadow: var(--shadow-lifted);
            }

            .loan-card::before {
                content: "";
                position: absolute;
                top: 14px;
                bottom: 14px;
                left: 0;
                width: 6px;
                border-radius: 0 999px 999px 0;
                background: var(--loan-accent);
            }

            .loan-card.loan-overdue {
                --loan-accent: #ec9373;
                background: linear-gradient(120deg, rgba(255, 247, 243, 0.95), rgba(255, 255, 255, 0.86));
            }

            .loan-card.loan-returned {
                --loan-accent: #8cd6b7;
                background: linear-gradient(120deg, rgba(245, 253, 249, 0.95), rgba(255, 255, 255, 0.86));
            }

            .loan-avatar {
                width: 48px;
                height: 48px;
                display: grid;
                place-items: center;
                border-radius: 16px;
                background: linear-gradient(135deg, var(--lavender), var(--blush));
                color: var(--lavender-strong);
                font-weight: 800;
                font-size: 1.05rem;
                flex: 0 0 auto;
            }

            .loan-card.loan-overdue .loan-avatar {
                background: linear-gradient(135deg, var(--peach), #ffd3c2);
                color: var(--peach-strong);
            }

            .loan-card.loan-returned .loan-avatar {
                background: linear-gradient(135deg, var(--mint), #c9f2df);
                color: var(--mint-strong);
            }

            .loan-main {
                min-width: 0;
            }

            .loan-book {
                font-family: var(--font-display);
                font-size: 1.02rem;
                font-weight: 600;
                line-height: 1.25;
                display: block;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .loan-borrower {
                font-size: 0.84rem;
                color: var(--muted);
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .loan-borrower strong {
                color: var(--ink-soft);
            }

            .date-chips {
                display: flex;
                gap: 0.9rem;
                flex-wrap: wrap;
            }

            .date-chip {
                display: flex;
                flex-direction: column;
                gap: 0.1rem;
            }

            .date-chip span {
                font-size: 0.64rem;
                font-weight: 800;
                letter-spacing: 0.09em;
                text-transform: uppercase;
                color: var(--muted);
            }

            .date-chip strong {
                font-size: 0.85rem;
                font-weight: 700;
                color: var(--ink-soft);
            }

            .loan-status {
                justify-self: start;
            }

            .loan-action {
                justify-self: end;
            }

            .loan-action form {
                margin: 0;
            }

            .loan-action .returned-note {
                font-size: 0.78rem;
                font-weight: 700;
                color: var(--mint-strong);
                white-space: nowrap;
            }

            /* ---------- Form layout ---------- */
            .form-layout {
                display: grid;
                grid-template-columns: minmax(0, 1.6fr) minmax(250px, 0.9fr);
                gap: 1.5rem;
                align-items: start;
            }

            .form-card {
                padding: 1.9rem;
                border-radius: var(--radius-xl);
                border: 1px solid var(--line);
                background: var(--card);
                box-shadow: var(--shadow-soft);
            }

            .form-card-head {
                display: flex;
                align-items: center;
                gap: 0.9rem;
                padding-bottom: 1.2rem;
                margin-bottom: 1.4rem;
                border-bottom: 1px dashed var(--line);
            }

            .form-card-head .stat-icon {
                width: 50px;
                height: 50px;
                border-radius: 17px;
            }

            .form-card-head h2 {
                margin: 0;
                font-size: 1.25rem;
            }

            .form-card-head p {
                color: var(--muted);
                font-size: 0.85rem;
            }

            .form-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 1.1rem 1.25rem;
            }

            .field {
                margin-bottom: 1.15rem;
            }

            .form-grid .field {
                margin-bottom: 0;
            }

            .field-full {
                grid-column: 1 / -1;
            }

            .field label {
                display: flex;
                align-items: center;
                gap: 0.4rem;
                margin-bottom: 0.45rem;
                font-size: 0.82rem;
                font-weight: 800;
                letter-spacing: 0.03em;
                text-transform: uppercase;
                color: var(--ink-soft);
            }

            .field label svg {
                width: 14px;
                height: 14px;
                color: var(--lavender-strong);
            }

            .field input,
            .field select {
                width: 100%;
                padding: 0.75rem 0.95rem;
                border: 1.5px solid var(--line);
                border-radius: 14px;
                background: var(--paper);
                color: var(--ink);
                font: inherit;
                font-size: 0.95rem;
                transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
            }

            .field input::placeholder {
                color: #b2a8c2;
            }

            .field input:hover,
            .field select:hover {
                border-color: var(--line-strong);
            }

            .field input:focus,
            .field select:focus {
                outline: none;
                background: #fff;
                border-color: #a992f5;
                box-shadow: 0 0 0 4px rgba(154, 131, 238, 0.16);
            }

            .field input.is-invalid,
            .field select.is-invalid {
                border-color: #e58b8b;
                background: #fff7f7;
            }

            .field-error {
                display: block;
                margin-top: 0.35rem;
                font-size: 0.8rem;
                font-weight: 700;
                color: #b84545;
            }

            .field-hint {
                display: block;
                margin-top: 0.35rem;
                font-size: 0.76rem;
                color: var(--muted);
            }

            .form-actions {
                display: flex;
                align-items: center;
                gap: 0.6rem;
                flex-wrap: wrap;
                margin-top: 1.65rem;
                padding-top: 1.35rem;
                border-top: 1px dashed var(--line);
            }

            .form-aside {
                display: flex;
                flex-direction: column;
                gap: 1rem;
            }

            .tip-card {
                padding: 1.35rem;
                border-radius: var(--radius-lg);
                border: 1px solid rgba(255, 255, 255, 0.6);
                background: linear-gradient(150deg, var(--lavender-soft), var(--blush-soft));
                box-shadow: var(--shadow-soft);
            }

            .tip-card.mint {
                background: linear-gradient(150deg, var(--mint-soft), #f2fbf6);
            }

            .tip-card.butter {
                background: linear-gradient(150deg, var(--butter-soft), #fff6e4);
            }

            .tip-card.peach {
                background: linear-gradient(150deg, var(--peach-soft), #fff7f1);
            }

            .tip-card h3 {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                margin: 0 0 0.6rem;
                font-family: var(--font-body);
                font-size: 0.8rem;
                font-weight: 800;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: var(--ink-soft);
            }

            .tip-card h3 svg {
                width: 16px;
                height: 16px;
                color: var(--lavender-strong);
            }

            .tip-card p {
                font-size: 0.88rem;
                color: var(--ink-soft);
            }

            .tip-list {
                margin: 0;
                padding: 0;
                list-style: none;
                display: flex;
                flex-direction: column;
                gap: 0.55rem;
            }

            .tip-list li {
                display: flex;
                align-items: flex-start;
                gap: 0.5rem;
                font-size: 0.86rem;
                color: var(--ink-soft);
            }

            .tip-list li::before {
                content: "";
                flex: 0 0 auto;
                width: 7px;
                height: 7px;
                margin-top: 0.5rem;
                border-radius: 50%;
                background: linear-gradient(135deg, #a992f5, #f5a8c4);
            }

            /* ---------- Detail page ---------- */
            .detail-grid {
                display: grid;
                grid-template-columns: minmax(240px, 0.75fr) minmax(0, 1.4fr);
                gap: 1.5rem;
                align-items: start;
                margin-bottom: 2rem;
            }

            .detail-cover {
                --cover-ink: #4c3c82;
                position: relative;
                min-height: 340px;
                padding: 1.75rem;
                border-radius: var(--radius-xl);
                overflow: hidden;
                display: flex;
                flex-direction: column;
                justify-content: flex-end;
                background: linear-gradient(145deg, #e6ddff 0%, #c5b1f8 100%);
                color: var(--cover-ink);
                box-shadow: var(--shadow-lifted);
            }

            .detail-cover.cover-1 {
                --cover-ink: #8a4428;
                background: linear-gradient(145deg, #ffe7d9 0%, #ffbea1 100%);
            }

            .detail-cover.cover-2 {
                --cover-ink: #1f6b4d;
                background: linear-gradient(145deg, #dcf9ee 0%, #9fe1c4 100%);
            }

            .detail-cover.cover-3 {
                --cover-ink: #7c5814;
                background: linear-gradient(145deg, #fff5d2 0%, #f7d47f 100%);
            }

            .detail-cover.cover-4 {
                --cover-ink: #903a60;
                background: linear-gradient(145deg, #ffe2ed 0%, #f7b0c8 100%);
            }

            .detail-cover::before {
                content: "";
                position: absolute;
                width: 240px;
                height: 240px;
                top: -120px;
                right: -90px;
                border-radius: 50%;
                border: 28px solid rgba(255, 255, 255, 0.4);
            }

            .detail-cover::after {
                content: "";
                position: absolute;
                width: 140px;
                height: 140px;
                bottom: -70px;
                left: -50px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.28);
            }

            .detail-cover .book-initial {
                position: absolute;
                top: 2rem;
                left: 2rem;
                font-size: 6rem;
                opacity: 0.85;
            }

            .detail-cover-title {
                position: relative;
                z-index: 1;
                font-family: var(--font-display);
                font-size: 1.6rem;
                font-weight: 600;
                line-height: 1.15;
            }

            .detail-cover-author {
                position: relative;
                z-index: 1;
                margin-top: 0.35rem;
                font-size: 0.86rem;
                font-weight: 700;
                opacity: 0.7;
            }

            .detail-panel {
                padding: 1.9rem;
                border-radius: var(--radius-xl);
                border: 1px solid var(--line);
                background: var(--card);
                box-shadow: var(--shadow-soft);
            }

            .detail-panel h1 {
                font-size: clamp(1.8rem, 3.5vw, 2.5rem);
            }

            .meta-chips {
                display: flex;
                flex-wrap: wrap;
                gap: 0.5rem;
                margin: 1.1rem 0 1.4rem;
            }

            .meta-chip {
                display: inline-flex;
                align-items: center;
                gap: 0.4rem;
                padding: 0.45rem 0.85rem;
                border-radius: 999px;
                background: var(--lavender-soft);
                border: 1px solid rgba(124, 102, 216, 0.14);
                font-size: 0.82rem;
                font-weight: 700;
                color: var(--ink-soft);
            }

            .meta-chip svg {
                width: 15px;
                height: 15px;
                color: var(--lavender-strong);
            }

            .detail-actions {
                display: flex;
                align-items: center;
                gap: 0.55rem;
                flex-wrap: wrap;
                padding-top: 1.25rem;
                border-top: 1px dashed var(--line);
            }

            .detail-actions form {
                margin: 0;
            }

            /* ---------- Timeline ---------- */
            .timeline {
                position: relative;
                display: flex;
                flex-direction: column;
                gap: 1rem;
                padding-left: 1.6rem;
            }

            .timeline::before {
                content: "";
                position: absolute;
                top: 0.6rem;
                bottom: 0.6rem;
                left: 0.45rem;
                width: 2px;
                border-radius: 999px;
                background: linear-gradient(to bottom, #cbbcf7, #f7c6d8, #bcebd6);
            }

            .timeline-item {
                position: relative;
                padding: 1.1rem 1.25rem;
                border-radius: var(--radius-lg);
                border: 1px solid var(--line);
                background: var(--card);
                box-shadow: var(--shadow-soft);
            }

            .timeline-item::before {
                content: "";
                position: absolute;
                left: -1.5rem;
                top: 1.35rem;
                width: 13px;
                height: 13px;
                border-radius: 50%;
                background: var(--lavender-strong);
                border: 3px solid var(--cream);
                box-shadow: 0 0 0 3px rgba(154, 131, 238, 0.2);
            }

            .timeline-item.is-overdue::before {
                background: var(--peach-strong);
                box-shadow: 0 0 0 3px rgba(217, 122, 85, 0.2);
            }

            .timeline-item.is-returned::before {
                background: var(--mint-strong);
                box-shadow: 0 0 0 3px rgba(63, 152, 114, 0.2);
            }

            .timeline-top {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.75rem;
                flex-wrap: wrap;
            }

            .timeline-borrower {
                font-family: var(--font-display);
                font-size: 1.05rem;
                font-weight: 600;
            }

            .timeline-meta {
                display: flex;
                flex-wrap: wrap;
                gap: 0.4rem 1.1rem;
                margin-top: 0.55rem;
                font-size: 0.82rem;
                color: var(--muted);
            }

            .timeline-meta span {
                display: inline-flex;
                align-items: center;
                gap: 0.3rem;
            }

            .timeline-meta svg {
                width: 14px;
                height: 14px;
                opacity: 0.7;
            }

            /* ---------- Empty state ---------- */
            .empty {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0.65rem;
                padding: 3rem 1.5rem;
                text-align: center;
                color: var(--muted);
                background: var(--card);
                border: 1.5px dashed var(--line-strong);
                border-radius: var(--radius-xl);
                box-shadow: var(--shadow-soft);
            }

            .empty-icon {
                width: 64px;
                height: 64px;
                display: grid;
                place-items: center;
                border-radius: 20px;
                background: linear-gradient(135deg, var(--lavender), var(--blush));
                color: var(--lavender-strong);
                margin-bottom: 0.35rem;
            }

            .empty-icon svg {
                width: 30px;
                height: 30px;
            }

            .empty strong {
                font-family: var(--font-display);
                font-size: 1.2rem;
                font-weight: 600;
                color: var(--ink);
            }

            .empty a {
                color: var(--lavender-strong);
                font-weight: 800;
                text-decoration: underline;
                text-underline-offset: 3px;
            }

            /* ---------- Flash ---------- */
            .flash,
            .errors {
                display: flex;
                align-items: flex-start;
                gap: 0.7rem;
                margin-bottom: 1.5rem;
                padding: 0.95rem 1.15rem;
                border-radius: var(--radius-md);
                font-size: 0.92rem;
                font-weight: 600;
                box-shadow: var(--shadow-soft);
            }

            .flash {
                background: linear-gradient(135deg, #e9f9f1, #f7fdfa);
                color: var(--mint-strong);
                border: 1px solid rgba(63, 152, 114, 0.24);
            }

            .errors {
                background: linear-gradient(135deg, #fff0ed, #fff8f6);
                color: #b24638;
                border: 1px solid rgba(200, 93, 93, 0.24);
            }

            .flash-icon {
                flex: 0 0 auto;
                width: 26px;
                height: 26px;
                display: grid;
                place-items: center;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.7);
            }

            .flash-icon svg {
                width: 15px;
                height: 15px;
            }

            .errors ul {
                margin: 0.4rem 0 0;
                padding-left: 1.15rem;
            }

            /* ---------- Pagination ---------- */
            .pagination {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                flex-wrap: wrap;
                margin-top: 1.5rem;
                padding: 0.85rem 1.1rem;
                border-radius: var(--radius-lg);
                background: var(--card);
                border: 1px solid var(--line);
                box-shadow: var(--shadow-soft);
                font-size: 0.86rem;
                font-weight: 700;
                color: var(--muted);
            }

            .pagination a {
                display: inline-flex;
                align-items: center;
                gap: 0.3rem;
                padding: 0.4rem 0.9rem;
                border-radius: 999px;
                background: var(--lavender-soft);
                color: var(--lavender-strong);
            }

            .pagination a:hover {
                background: var(--lavender);
                text-decoration: none;
            }

            .pagination .disabled {
                color: #b7aec6;
                padding: 0.4rem 0.9rem;
            }

            /* ---------- Landing page ---------- */
            .landing-hero {
                position: relative;
                display: grid;
                grid-template-columns: minmax(0, 1.2fr) minmax(280px, 0.8fr);
                gap: 2rem;
                align-items: center;
                padding: 3rem 2.5rem;
                border-radius: 34px;
                border: 1px solid rgba(255, 255, 255, 0.75);
                background:
                    radial-gradient(30rem 24rem at 100% 0%, rgba(255, 208, 168, 0.75) 0%, transparent 55%),
                    radial-gradient(26rem 22rem at 0% 100%, rgba(200, 239, 222, 0.8) 0%, transparent 60%),
                    linear-gradient(135deg, #f4edff 0%, #ffe9f1 55%, #fff7e8 100%);
                box-shadow: var(--shadow-lifted);
                overflow: hidden;
            }

            .landing-hero::before {
                content: "";
                position: absolute;
                width: 300px;
                height: 300px;
                top: -170px;
                left: 34%;
                border-radius: 50%;
                border: 30px solid rgba(255, 255, 255, 0.32);
            }

            .landing-copy {
                position: relative;
                z-index: 1;
            }

            .landing-copy h1 {
                font-size: clamp(2.4rem, 5.4vw, 4rem);
                max-width: 13ch;
            }

            .landing-copy h1 em {
                font-style: italic;
                background: linear-gradient(120deg, #8c74e8, #d879aa 60%, #e89b58);
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
            }

            .landing-copy > p {
                margin-top: 1.1rem;
                max-width: 34rem;
                color: var(--ink-soft);
                font-size: 1.05rem;
            }

            .landing-art {
                position: relative;
                z-index: 1;
                min-height: 330px;
                display: grid;
                place-items: center;
            }

            .book-stack {
                position: relative;
                width: 280px;
                height: 300px;
            }

            .stack-book {
                position: absolute;
                width: 158px;
                height: 214px;
                border-radius: 18px;
                box-shadow: 0 26px 44px -22px rgba(80, 56, 122, 0.55);
                border: 1px solid rgba(255, 255, 255, 0.6);
                overflow: hidden;
            }

            .stack-book::before {
                content: "";
                position: absolute;
                top: 14px;
                bottom: 14px;
                left: 13px;
                width: 7px;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.55);
            }

            .stack-book::after {
                content: "";
                position: absolute;
                width: 110px;
                height: 110px;
                top: -50px;
                right: -40px;
                border-radius: 50%;
                border: 16px solid rgba(255, 255, 255, 0.38);
            }

            .stack-book span {
                position: absolute;
                left: 34px;
                bottom: 24px;
                font-family: var(--font-display);
                font-size: 2.4rem;
                font-weight: 600;
                opacity: 0.85;
            }

            .stack-book.one {
                top: 18px;
                left: 16px;
                transform: rotate(-9deg);
                background: linear-gradient(150deg, #ded2ff, #b49cf5);
                color: #4c3c82;
            }

            .stack-book.two {
                top: 48px;
                left: 90px;
                transform: rotate(5deg);
                background: linear-gradient(150deg, #ffe3d2, #ffb595);
                color: #8a4428;
            }

            .stack-book.three {
                top: 92px;
                left: 46px;
                transform: rotate(-3deg);
                background: linear-gradient(150deg, #d9f8eb, #96ddc0);
                color: #1f6b4d;
            }

            .sparkle {
                position: absolute;
                width: 34px;
                height: 34px;
                color: #e2a24b;
                animation: twinkle 4s ease-in-out infinite;
            }

            .sparkle.s1 { top: 6px; right: 4px; }
            .sparkle.s2 { bottom: 22px; left: 0; width: 26px; height: 26px; color: #d879aa; animation-delay: -1.5s; }
            .sparkle.s3 { bottom: 0; right: 36px; width: 20px; height: 20px; color: #8c74e8; animation-delay: -2.7s; }

            @keyframes twinkle {
                0%, 100% { transform: scale(1) rotate(0deg); opacity: 0.75; }
                50% { transform: scale(1.15) rotate(12deg); opacity: 1; }
            }

            .feature-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 1.25rem;
                margin-top: 2.5rem;
            }

            .feature-card {
                padding: 1.6rem;
                border-radius: var(--radius-xl);
                border: 1px solid var(--line);
                background: var(--card);
                box-shadow: var(--shadow-soft);
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }

            .feature-card:hover {
                transform: translateY(-4px);
                box-shadow: var(--shadow-lifted);
            }

            .feature-icon {
                width: 50px;
                height: 50px;
                display: grid;
                place-items: center;
                border-radius: 17px;
                margin-bottom: 1rem;
                background: var(--lavender);
                color: var(--lavender-strong);
            }

            .feature-card:nth-child(2) .feature-icon {
                background: var(--peach);
                color: var(--peach-strong);
            }

            .feature-card:nth-child(3) .feature-icon {
                background: var(--mint);
                color: var(--mint-strong);
            }

            .feature-icon svg {
                width: 24px;
                height: 24px;
            }

            .feature-card h3 {
                font-size: 1.15rem;
                margin: 0 0 0.45rem;
            }

            .feature-card p {
                color: var(--muted);
                font-size: 0.92rem;
            }

            .steps {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 1rem;
                margin-top: 1.25rem;
            }

            .step {
                position: relative;
                padding: 1.35rem 1.4rem;
                border-radius: var(--radius-lg);
                background: linear-gradient(150deg, rgba(255, 255, 255, 0.9), rgba(255, 249, 243, 0.85));
                border: 1px solid var(--line);
                box-shadow: var(--shadow-soft);
            }

            .step-number {
                display: inline-grid;
                place-items: center;
                width: 34px;
                height: 34px;
                border-radius: 12px;
                margin-bottom: 0.7rem;
                background: linear-gradient(135deg, #a992f5, #f5a8c4);
                color: #fff;
                font-weight: 800;
                font-size: 0.9rem;
            }

            .step h3 {
                font-size: 1.02rem;
                margin: 0 0 0.3rem;
            }

            .step p {
                color: var(--muted);
                font-size: 0.88rem;
            }

            .cta-band {
                position: relative;
                overflow: hidden;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1.5rem;
                flex-wrap: wrap;
                margin-top: 2.5rem;
                padding: 2.2rem 2.4rem;
                border-radius: var(--radius-xl);
                background: linear-gradient(135deg, #efe6ff 0%, #ffe5ee 55%, #fff3df 100%);
                border: 1px solid rgba(255, 255, 255, 0.7);
                box-shadow: var(--shadow-soft);
            }

            .cta-band::after {
                content: "";
                position: absolute;
                width: 220px;
                height: 220px;
                right: -80px;
                top: -110px;
                border-radius: 50%;
                border: 24px solid rgba(255, 255, 255, 0.35);
            }

            .cta-band h2 {
                margin: 0 0 0.35rem;
            }

            .cta-band p {
                color: var(--ink-soft);
                font-size: 0.95rem;
            }

            .cta-band .hero-actions {
                position: relative;
                z-index: 1;
            }

            /* ---------- Footer ---------- */
            .site-footer {
                max-width: 76rem;
                margin: 0 auto;
                padding: 0 1.5rem 2.5rem;
                text-align: center;
                color: var(--muted);
                font-size: 0.82rem;
            }

            .site-footer .footer-inner {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 0.45rem;
                padding-top: 1.5rem;
                border-top: 1px dashed var(--line);
            }

            .site-footer svg {
                width: 14px;
                height: 14px;
                color: #d879aa;
            }

            /* ---------- Misc ---------- */
            .back-link {
                display: inline-flex;
                align-items: center;
                gap: 0.4rem;
                margin-top: 1.5rem;
                font-weight: 800;
                color: var(--lavender-strong);
                font-size: 0.88rem;
            }

            .back-link svg {
                width: 15px;
                height: 15px;
            }

            .back-link:hover {
                text-decoration: underline;
                text-underline-offset: 3px;
            }

            .subtle-note {
                margin-top: 1.25rem;
                padding: 0.9rem 1.1rem;
                border-radius: var(--radius-md);
                background: var(--butter-soft);
                border: 1px solid rgba(176, 125, 29, 0.18);
                font-size: 0.85rem;
                color: #8a641c;
            }

            /* ---------- Responsive ---------- */
            @media (max-width: 960px) {
                .stat-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }

                .stat-grid.three {
                    grid-template-columns: repeat(3, minmax(0, 1fr));
                }

                .form-layout,
                .detail-grid {
                    grid-template-columns: 1fr;
                }

                .landing-hero {
                    grid-template-columns: 1fr;
                    padding: 2.25rem 1.75rem;
                }

                .landing-art {
                    min-height: 280px;
                }

                .book-stack {
                    transform: scale(0.9);
                }

                .feature-grid,
                .steps {
                    grid-template-columns: 1fr;
                }

                .loan-card {
                    grid-template-columns: auto minmax(0, 1fr) auto;
                    row-gap: 0.85rem;
                }

                .loan-card .date-chips {
                    grid-column: 2 / 3;
                }

                .loan-card .loan-status {
                    grid-column: 3 / 4;
                    justify-self: end;
                }

                .loan-card .loan-action {
                    grid-column: 2 / 4;
                    justify-self: start;
                }
            }

            @media (max-width: 720px) {
                .header-inner {
                    padding: 0.8rem 1rem;
                    gap: 0.8rem;
                }

                .nav-links {
                    width: 100%;
                    justify-content: flex-start;
                    flex-wrap: nowrap;
                    overflow-x: auto;
                    padding-bottom: 0.15rem;
                    scrollbar-width: none;
                }

                .nav-links::-webkit-scrollbar {
                    display: none;
                }

                .nav-link {
                    flex: 0 0 auto;
                    padding: 0.45rem 0.8rem;
                    font-size: 0.84rem;
                }

                .brand-tagline {
                    display: none;
                }

                main {
                    padding: 1.75rem 1rem 3.5rem;
                }

                .page-hero {
                    padding: 1.6rem 1.4rem;
                }

                .page-head {
                    align-items: flex-start;
                }

                .form-grid {
                    grid-template-columns: 1fr;
                }

                .detail-cover {
                    min-height: 260px;
                }

                .detail-cover .book-initial {
                    font-size: 4.5rem;
                    top: 1.5rem;
                    left: 1.5rem;
                }

                .cta-band {
                    padding: 1.6rem 1.4rem;
                }
            }

            @media (max-width: 560px) {
                .stat-grid,
                .stat-grid.three {
                    grid-template-columns: 1fr;
                }

                .book-grid {
                    grid-template-columns: 1fr;
                }

                .loan-card {
                    grid-template-columns: auto minmax(0, 1fr);
                }

                .loan-card .loan-status {
                    grid-column: 2 / 3;
                    justify-self: start;
                }

                .loan-card .loan-action {
                    grid-column: 2 / 3;
                }

                .pagination {
                    justify-content: center;
                }
            }

            @media (prefers-reduced-motion: reduce) {
                *,
                *::before,
                *::after {
                    animation-duration: 0.001ms !important;
                    animation-iteration-count: 1 !important;
                    transition-duration: 0.001ms !important;
                    scroll-behavior: auto !important;
                }
            }
        </style>
    </head>
    <body>
        <div class="bg-orb one" aria-hidden="true"></div>
        <div class="bg-orb two" aria-hidden="true"></div>
        <div class="bg-orb three" aria-hidden="true"></div>

        <header class="site-header">
            <div class="header-inner">
                <a href="{{ route('books.index') }}" class="brand" aria-label="Lumina Library home">
                    <span class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"></path>
                            <path d="M4 20.5A2.5 2.5 0 0 1 6.5 18H20"></path>
                            <path d="M9 7h7"></path>
                        </svg>
                    </span>
                    <span>
                        <span class="brand-name">Lumina Library</span>
                        <span class="brand-tagline">Read &middot; Lend &middot; Return</span>
                    </span>
                </a>

                <nav class="nav-links" aria-label="Primary">
                    <a
                        href="{{ route('books.index') }}"
                        @class(['nav-link', 'active' => request()->routeIs('books.*') && ! request()->routeIs('books.create')])
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                        </svg>
                        Books
                    </a>

                    <a
                        href="{{ route('books.create') }}"
                        @class(['nav-link', 'active' => request()->routeIs('books.create')])
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14"></path>
                        </svg>
                        Add book
                    </a>

                    <a
                        href="{{ route('borrowings.index') }}"
                        @class(['nav-link', 'active' => request()->routeIs('borrowings.index')])
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 6h18"></path>
                            <path d="M7 12h14"></path>
                            <path d="M11 18h10"></path>
                        </svg>
                        Borrowing log
                    </a>

                    <a
                        href="{{ route('borrowings.create') }}"
                        @class(['nav-link', 'active' => request()->routeIs('borrowings.create')])
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                            <path d="M14 7l-2 5 3-1-2 5"></path>
                        </svg>
                        New borrowing
                    </a>
                </nav>
            </div>
        </header>

        <main>
            @if (session('success'))
                <div class="flash" role="status">
                    <span class="flash-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5"></path>
                        </svg>
                    </span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="errors" role="alert">
                    <span class="flash-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 8v5"></path>
                            <path d="M12 17h.01"></path>
                            <circle cx="12" cy="12" r="9"></circle>
                        </svg>
                    </span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="errors" role="alert">
                    <span class="flash-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 8v5"></path>
                            <path d="M12 17h.01"></path>
                            <circle cx="12" cy="12" r="9"></circle>
                        </svg>
                    </span>
                    <div>
                        <strong>Please fix the following:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="site-footer">
            <div class="footer-inner">
                <span>Made with</span>
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 21s-7.5-4.6-9.6-8.6C.7 9.1 2.3 5.5 5.7 4.6c2-.5 3.9.4 5 2 .9-1.6 2.9-2.5 5-2 3.4.9 5 4.5 3.3 7.8C19.5 16.4 12 21 12 21z"></path>
                </svg>
                <span>for curious readers everywhere</span>
            </div>
        </footer>
    </body>
</html>
