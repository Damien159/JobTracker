@props([
    'sidebar' => false,
])

{{-- Wortmarke: "Job" in Magenta, "Tracker" in der Textfarbe des Modus --}}
<a {{ $attributes->merge(['href' => route('dashboard')])->class(['flex items-center gap-2 rounded-md', 'py-2' => $sidebar]) }}>
    <flux:icon name="briefcase" variant="solid" @class(['shrink-0 text-brand-accent', 'size-6' => $sidebar, 'size-6 sm:size-7' => ! $sidebar]) />
    <span @class(['font-bold tracking-tight', 'text-lg' => $sidebar, 'text-lg sm:text-xl' => ! $sidebar])>
        <span class="text-brand-accent">Job</span><span class="text-ink">Tracker</span>
    </span>
</a>
