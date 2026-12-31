{{-- Einheitlicher Seitenrahmen: Überschrift, kurze Beschreibung und Aktionen rechts --}}
@props([
    'title',
    'description' => null,
    'width' => 'max-w-6xl',
])

<div {{ $attributes->class(['mx-auto w-full', $width]) }}>
    <header class="mb-8 flex flex-wrap items-end justify-between gap-x-6 gap-y-4">
        <div class="min-w-0">
            @isset($before)
                <div class="mb-3">{{ $before }}</div>
            @endisset
            <h1 class="text-2xl font-semibold tracking-tight text-balance text-ink sm:text-[1.75rem] sm:leading-tight">
                {{ $title }}
            </h1>
            @if ($description)
                <p class="mt-1.5 max-w-prose text-sm text-muted">{{ $description }}</p>
            @endif
        </div>

        @isset($actions)
            <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
        @endisset
    </header>

    {{ $slot }}
</div>
