@props(['status'])

<span {{ $attributes->class('status-pill') }} data-status="{{ \App\Enums\ApplicationStatus::toneFor($status) }}">
    <span class="status-dot" aria-hidden="true"></span>
    {{ \App\Enums\ApplicationStatus::labelFor($status) }}
</span>
