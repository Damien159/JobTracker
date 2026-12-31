@php
    $count = $applications->count();
    $filtered = $this->hasFilters();
@endphp

<x-page title="Bewerbungen"
    :description="$hasAny ? ($filtered ? $count.' von deinen Bewerbungen passen zu den Filtern.' : ($count === 1 ? '1 Bewerbung' : $count.' Bewerbungen')) : null">
    <x-slot:actions>
        @if ($hasAny)
            <flux:button wire:click="export" icon="arrow-down-tray" variant="ghost">CSV exportieren</flux:button>
        @endif
        <flux:button :href="route('applications.import')" wire:navigate icon="folder-arrow-down" variant="ghost">
            Ordner importieren
        </flux:button>
        <flux:modal.trigger name="create-application">
            <flux:button variant="primary" icon="plus">Neue Bewerbung</flux:button>
        </flux:modal.trigger>
    </x-slot:actions>

    @if (! $hasAny)
        <section class="panel px-6 py-12 sm:px-12 sm:py-16">
            <div class="max-w-lg">
                <h2 class="text-lg font-semibold text-ink">Noch keine Bewerbungen</h2>
                <p class="mt-2 text-sm text-muted">
                    Leg deine erste Bewerbung an oder importiere einen Bewerbungsordner mit Lebenslauf und Anschreiben.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <flux:modal.trigger name="create-application">
                        <flux:button variant="primary" icon="plus">Erste Bewerbung anlegen</flux:button>
                    </flux:modal.trigger>
                    <flux:button :href="route('applications.import')" wire:navigate icon="folder-arrow-down">
                        Ordner importieren
                    </flux:button>
                </div>
            </div>
        </section>
    @else
        {{-- Filter --}}
        <form role="search" class="mb-6 grid grid-cols-2 gap-3 lg:grid-cols-[minmax(0,1.6fr)_repeat(4,minmax(0,1fr))]"
            wire:submit.prevent>
            <div class="relative col-span-2 lg:col-span-1">
                <label for="filter-search" class="sr-only">Suchen</label>
                <flux:icon name="magnifying-glass" class="pointer-events-none absolute start-3 top-1/2 size-4 -translate-y-1/2 text-muted" />
                <input id="filter-search" type="search" wire:model.live.debounce.300ms="search"
                    placeholder="Firma oder Position suchen" class="field ps-9" autocomplete="off">
            </div>

            <div>
                <label for="filter-status" class="sr-only">Status</label>
                <select id="filter-status" wire:model.live="statusFilter" class="field">
                    <option value="">Alle Status</option>
                    @foreach (\App\Enums\ApplicationStatus::options() as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-source" class="sr-only">Gefunden über</label>
                <select id="filter-source" wire:model.live="sourceFilter" class="field">
                    <option value="">Alle Quellen</option>
                    @foreach (\App\Enums\ApplicationSource::options() as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-period" class="sr-only">Zeitraum</label>
                <select id="filter-period" wire:model.live="period" class="field">
                    <option value="">Gesamter Zeitraum</option>
                    <option value="30">Letzte 30 Tage</option>
                    <option value="90">Letzte 90 Tage</option>
                    <option value="365">Letzte 12 Monate</option>
                </select>
            </div>

            <div>
                <label for="filter-sort" class="sr-only">Sortierung</label>
                <select id="filter-sort" wire:model.live="sortBy" class="field">
                    <option value="date">Neueste zuerst</option>
                    <option value="company">Nach Firma</option>
                </select>
            </div>
        </form>

        @if ($applications->isEmpty())
            <section class="panel px-6 py-12 text-center">
                <h2 class="text-base font-semibold text-ink">Keine Bewerbung passt zu diesen Filtern.</h2>
                <p class="mt-1 text-sm text-muted">Ändere die Suche oder setze die Filter zurück.</p>
                <flux:button wire:click="resetFilters" class="mt-5">Filter zurücksetzen</flux:button>
            </section>
        @else
            @if ($filtered)
                <div class="-mt-2 mb-4">
                    <button type="button" wire:click="resetFilters" class="link text-sm">Filter zurücksetzen</button>
                </div>
            @endif

            {{-- Ab Tablet: Tabelle --}}
            <div class="panel hidden overflow-hidden md:block" wire:loading.class="opacity-60" wire:target="search,statusFilter,sourceFilter,period,sortBy">
                <table class="w-full text-start text-sm">
                    <caption class="sr-only">Deine Bewerbungen</caption>
                    <thead class="border-b border-line bg-sunken text-muted">
                        <tr>
                            <th scope="col" class="px-5 py-3 text-start font-medium">Firma</th>
                            <th scope="col" class="px-5 py-3 text-start font-medium">Position</th>
                            <th scope="col" class="px-5 py-3 text-start font-medium">Status</th>
                            <th scope="col" class="hidden px-5 py-3 text-start font-medium lg:table-cell">Ansprechperson</th>
                            <th scope="col" class="px-5 py-3 text-end font-medium">Beworben am</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($applications as $application)
                            @php $current = $application->statusHistories->first()?->status ?? 'beworben'; @endphp
                            <tr wire:key="row-{{ $application->id }}" data-application-row class="transition-colors hover:bg-sunken">
                                <td class="px-5 py-3.5">
                                    <a href="{{ route('applications.show', $application->id) }}" wire:navigate
                                        class="flex items-center gap-3 font-medium text-ink hover:text-accent-ink">
                                        <x-company-mark :name="$application->company->name" size="sm" />
                                        <span class="truncate">{{ $application->company->name }}</span>
                                    </a>
                                </td>
                                <td class="max-w-72 px-5 py-3.5">
                                    <a href="{{ route('applications.show', $application->id) }}" wire:navigate
                                        class="block truncate text-ink hover:text-accent-ink" tabindex="-1">
                                        {{ $application->job_title }}
                                    </a>
                                </td>
                                <td class="px-5 py-3.5">
                                    @include('livewire.applications.partials.status-select', ['application' => $application, 'current' => $current])
                                </td>
                                <td class="hidden px-5 py-3.5 text-muted lg:table-cell">
                                    {{ $application->contact?->name ?? '–' }}
                                </td>
                                <td class="px-5 py-3.5 text-end whitespace-nowrap text-muted">
                                    <time datetime="{{ $application->application_date->toDateString() }}">{{ $application->application_date->format('d.m.Y') }}</time>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Handy: Liste --}}
            <ul class="panel divide-y divide-line md:hidden" aria-label="Deine Bewerbungen">
                @foreach ($applications as $application)
                    @php $current = $application->statusHistories->first()?->status ?? 'beworben'; @endphp
                    <li wire:key="card-{{ $application->id }}" data-application-row class="flex items-start gap-3 p-4">
                        <x-company-mark :name="$application->company->name" size="sm" class="mt-0.5" />
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('applications.show', $application->id) }}" wire:navigate
                                class="block font-medium text-ink">
                                <span class="block truncate">{{ $application->job_title }}</span>
                                <span class="block truncate text-sm font-normal text-muted">{{ $application->company->name }}</span>
                            </a>
                            <div class="mt-2.5 flex items-center justify-between gap-3">
                                @include('livewire.applications.partials.status-select', ['application' => $application, 'current' => $current])
                                <time class="text-sm text-muted" datetime="{{ $application->application_date->toDateString() }}">{{ $application->application_date->format('d.m.Y') }}</time>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    @endif

    <flux:modal name="create-application" class="w-full md:max-w-2xl">
        <livewire:applications.create />
    </flux:modal>
</x-page>
