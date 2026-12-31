{{-- Initiale einer Firma oder Person; rein dekorativ, der Name steht daneben --}}
@props(['name', 'size' => 'md'])

<span aria-hidden="true" {{ $attributes->class([
    'inline-flex shrink-0 items-center justify-center rounded-lg bg-zinc-200 font-semibold text-zinc-700 dark:bg-zinc-700 dark:text-zinc-100',
    'size-8 text-xs' => $size === 'sm',
    'size-10 text-sm' => $size === 'md',
    'size-14 text-lg' => $size === 'lg',
]) }}>{{ mb_strtoupper(mb_substr(trim($name), 0, 1)) }}</span>
