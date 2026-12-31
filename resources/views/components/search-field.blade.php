{{-- Suchfeld mit Lupe und Label für Screenreader; wire:model wird durchgereicht --}}
@props(['id', 'label' => 'Suchen', 'placeholder' => null])

<div class="relative">
    <label for="{{ $id }}" class="sr-only">{{ $label }}</label>
    <flux:icon name="magnifying-glass" class="pointer-events-none absolute start-3 top-1/2 size-4 -translate-y-1/2 text-muted" />
    <input id="{{ $id }}" type="search" autocomplete="off" placeholder="{{ $placeholder }}"
        {{ $attributes->class('field ps-9') }}>
</div>
