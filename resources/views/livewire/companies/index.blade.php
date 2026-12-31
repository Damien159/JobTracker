<x-page title="Unternehmen"
    description="Alle Firmen, bei denen du dich beworben hast. Neue Firmen entstehen beim Anlegen einer Bewerbung.">
    @if (! $hasAny)
        <section class="panel px-6 py-12 sm:px-12">
            <h2 class="text-base font-semibold text-ink">Noch keine Unternehmen</h2>
            <p class="mt-1 max-w-prose text-sm text-muted">Sobald du eine Bewerbung anlegst oder einen Ordner importierst, steht die Firma hier.</p>
            <flux:button :href="route('applications.index')" wire:navigate class="mt-5">Zu den Bewerbungen</flux:button>
        </section>
    @else
        <div class="mb-6 max-w-md">
            <x-search-field id="company-search" placeholder="Firma suchen" wire:model.live.debounce.300ms="search" />
        </div>

        @if ($companies->isEmpty())
            <p class="panel px-6 py-10 text-center text-sm text-muted">Keine Firma heißt so. Prüfe die Schreibweise.</p>
        @else
            <ul class="panel divide-y divide-line" aria-label="Unternehmen">
                @foreach ($companies as $company)
                    @php
                        $website = $company->website
                            ? (preg_match('#^https?://#i', $company->website) ? $company->website : 'https://'.$company->website)
                            : null;
                        $meta = $company->applications_count.' '.($company->applications_count === 1 ? 'Bewerbung' : 'Bewerbungen')
                            .', '.$company->contacts_count.' '.($company->contacts_count === 1 ? 'Kontakt' : 'Kontakte');
                        if ($company->applications_max_application_date) {
                            $meta .= ', zuletzt am '.\Illuminate\Support\Carbon::parse($company->applications_max_application_date)->format('d.m.Y');
                        }
                    @endphp
                    <li wire:key="company-{{ $company->id }}" class="flex flex-wrap items-center gap-x-4 gap-y-2 px-5 py-4 sm:px-6">
                        <x-company-mark :name="$company->name" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium text-ink">{{ $company->name }}</p>
                            <p class="text-sm text-muted">{{ $meta }}</p>
                        </div>
                        <div class="flex w-full items-center gap-4 ps-14 text-sm sm:w-auto sm:ps-0">
                            @if ($website)
                                <a href="{{ $website }}" target="_blank" rel="noopener noreferrer" class="link">
                                    Website<span class="sr-only"> von {{ $company->name }} (öffnet in neuem Tab)</span>
                                </a>
                            @endif
                            @if ($company->applications_count > 0)
                                <a href="{{ route('applications.index', ['q' => $company->name]) }}" wire:navigate class="link">
                                    Bewerbungen ansehen<span class="sr-only"> bei {{ $company->name }}</span>
                                </a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    @endif
</x-page>
