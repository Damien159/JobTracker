{{-- Status direkt in der Liste ändern; sieht aus wie die Statusmarke --}}
<div class="relative inline-flex" data-status="{{ \App\Enums\ApplicationStatus::toneFor($current) }}">
    <select wire:change="updateStatus({{ $application->id }}, $event.target.value)"
        aria-label="Status von {{ $application->job_title }} bei {{ $application->company->name }}"
        class="status-select">
        @foreach (\App\Enums\ApplicationStatus::options() as $value => $label)
            <option value="{{ $value }}" @selected($current === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <flux:icon name="chevron-down" variant="micro" class="pointer-events-none absolute end-2 top-1/2 size-3.5 -translate-y-1/2" style="color: var(--st-fg)" />
</div>
