<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />

<title>{{ filled($title ?? null) ? $title.' – '.config('app.name', 'JobTracker') : config('app.name', 'JobTracker') }}</title>
<meta name="description" content="{{ $description ?? 'JobTracker sammelt deine Bewerbungen, Ansprechpersonen und Unterlagen an einem Ort, zeigt den Status jeder Bewerbung und erinnert dich ans Nachfassen.' }}" />
<meta name="color-scheme" content="light dark" />
<meta name="theme-color" content="#f4f4f5" media="(prefers-color-scheme: light)" />
<meta name="theme-color" content="#333333" media="(prefers-color-scheme: dark)" />

<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
