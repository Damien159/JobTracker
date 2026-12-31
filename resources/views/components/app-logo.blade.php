@props([
    'sidebar' => false,
])

{{-- Wortmarke: "Job" in Magenta, "Tracker" in der Textfarbe des Modus.
     Immer mindestens 20px fett: erst ab dieser Größe gilt sie als großer Text,
     für den das Magenta (3,2:1 auf Graphit, 3,9:1 auf Weiß) ausreicht. --}}
<a {{ $attributes->merge(['href' => route('dashboard')])->class(['flex items-center gap-2 rounded-md', 'py-2' => $sidebar]) }}>
    <flux:icon name="briefcase" variant="solid" @class(['shrink-0 text-brand-accent', 'size-6' => $sidebar, 'size-6 sm:size-7' => ! $sidebar]) />
    <span class="text-xl font-bold tracking-tight">
        <span class="text-brand-accent">Job</span><span class="text-ink">Tracker</span>
    </span>
</a>
