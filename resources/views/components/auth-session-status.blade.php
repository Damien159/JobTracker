@props([
    'status',
])

@if ($status)
    <div role="status" {{ $attributes->merge(['class' => 'rounded-lg border border-emerald-600/30 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 dark:border-emerald-400/30 dark:bg-emerald-950/40 dark:text-emerald-200']) }}>
        {{ $status }}
    </div>
@endif
