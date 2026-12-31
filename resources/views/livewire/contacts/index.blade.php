<x-page title="Kontakte"
    description="Deine Ansprechpersonen bei den Firmen. Kontakte entstehen beim Anlegen oder Bearbeiten einer Bewerbung.">
    @if (! $hasAny)
        <section class="panel px-6 py-12 sm:px-12">
            <h2 class="text-base font-semibold text-ink">Noch keine Kontakte</h2>
            <p class="mt-1 max-w-prose text-sm text-muted">Trag bei einer Bewerbung eine Ansprechperson ein, dann findest du sie hier wieder.</p>
            <flux:button :href="route('applications.index')" wire:navigate class="mt-5">Zu den Bewerbungen</flux:button>
        </section>
    @else
        <div class="mb-6 max-w-md">
            <x-search-field id="contact-search" placeholder="Name, E-Mail oder Firma suchen" wire:model.live.debounce.300ms="search" />
        </div>

        @if ($contacts->isEmpty())
            <p class="panel px-6 py-10 text-center text-sm text-muted">Kein Kontakt passt zu dieser Suche.</p>
        @else
            <ul class="panel divide-y divide-line" aria-label="Kontakte">
                @foreach ($contacts as $contact)
                    <li wire:key="contact-{{ $contact->id }}" class="flex flex-wrap items-center gap-x-4 gap-y-2 px-5 py-4 sm:px-6">
                        <x-company-mark :name="$contact->name" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium text-ink">{{ $contact->name }}</p>
                            <p class="truncate text-sm text-muted">
                                {{ $contact->position ? $contact->position.' bei ' : '' }}{{ $contact->company?->name }}
                            </p>
                        </div>
                        <div class="flex w-full flex-col gap-1 ps-14 text-sm sm:w-auto sm:items-end sm:ps-0">
                            @if ($contact->email)
                                <a href="mailto:{{ $contact->email }}" class="link">{{ $contact->email }}</a>
                            @endif
                            @if ($contact->phone)
                                <a href="tel:{{ preg_replace('/[^\d+]/', '', $contact->phone) }}" class="link">{{ $contact->phone }}</a>
                            @endif
                            @if (! $contact->email && ! $contact->phone)
                                <span class="text-muted">Keine Kontaktdaten</span>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    @endif
</x-page>
