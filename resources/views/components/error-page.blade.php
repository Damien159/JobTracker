{{--
    Gemeinsamer Rahmen der Fehlerseiten. Bewusst ohne Vite, Livewire und Datenbank:
    Fehlerseiten müssen auch dann funktionieren, wenn genau das ausgefallen ist.
--}}
@props([
    'code',
    'title',
    'message',
])
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="color-scheme" content="light dark">
    <title>{{ $title }} – {{ config('app.name', 'JobTracker') }}</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <style>
        :root {
            --page: #f4f4f5;
            --ink: #333333;
            --muted: #5f5f62;
            --line: #e4e4e6;
            --brand: #fd105e;
            --button: #d6004f;
            --link: #c2004a;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --page: #333333;
                --ink: #f4f4f5;
                --muted: #c4c4c7;
                --line: #474747;
                --link: #ff7aa3;
            }
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100dvh;
            display: grid;
            place-items: center;
            padding: 2rem 1.5rem;
            background: var(--page);
            color: var(--ink);
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            line-height: 1.5;
        }

        main { width: 100%; max-width: 30rem; }

        .wordmark { font-size: 1.25rem; font-weight: 700; letter-spacing: -0.01em; color: var(--ink); text-decoration: none; }
        .wordmark span { color: var(--brand); }

        .code {
            margin: 3rem 0 0.75rem;
            padding-top: 0.75rem;
            border-top: 3px solid var(--brand);
            width: fit-content;
            color: var(--muted);
            font-size: 0.875rem;
            font-variant-numeric: tabular-nums;
        }

        h1 { margin: 0; font-size: 1.75rem; line-height: 1.2; letter-spacing: -0.015em; text-wrap: balance; }
        p { margin: 0.75rem 0 0; color: var(--muted); }

        .actions { display: flex; flex-wrap: wrap; gap: 0.75rem 1.25rem; align-items: center; margin-top: 2rem; }

        .button {
            display: inline-block;
            padding: 0.625rem 1rem;
            border-radius: 0.5rem;
            background: var(--button);
            color: #ffffff;
            font-weight: 600;
            text-decoration: none;
        }

        .link { color: var(--link); font-weight: 500; text-underline-offset: 3px; }

        a:focus-visible { outline: 2px solid var(--brand); outline-offset: 3px; }
    </style>
</head>

<body>
    <main>
        <a class="wordmark" href="{{ url('/') }}"><span>Job</span>Tracker</a>

        <p class="code">Fehler {{ $code }}</p>
        <h1>{{ $title }}</h1>
        <p>{{ $message }}</p>

        <div class="actions">
            {{ $slot }}
        </div>
    </main>
</body>

</html>
