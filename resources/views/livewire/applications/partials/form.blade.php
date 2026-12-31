{{--
    Gemeinsames Formular für "Neue Bewerbung" und "Bewerbung bearbeiten".
    Erwartet: $heading, $submitLabel, $idPrefix (für eindeutige IDs, beide Modals können auf einer Seite liegen)
--}}
<form wire:submit="save" class="space-y-8" novalidate>
    <div>
        <flux:heading size="lg" level="2">{{ $heading }}</flux:heading>
        <flux:text class="mt-1">Pflichtfelder sind Firma, Position und Bewerbungsdatum.</flux:text>
    </div>

    <fieldset class="space-y-5">
        <legend class="mb-4 text-sm font-semibold text-ink">Stelle</legend>

        <div class="relative" wire:keydown.escape="dismissSuggestions">
            <flux:input wire:model.live.debounce.300ms="companyName" label="Firma" required autocomplete="off"
                placeholder="z. B. Alpenbyte GmbH" aria-autocomplete="list"
                aria-controls="{{ $idPrefix }}-company-suggestions" />

            @if (count($companySuggestions) > 0)
                <div id="{{ $idPrefix }}-company-suggestions"
                    class="absolute inset-x-0 top-full z-20 mt-1 overflow-hidden rounded-lg border border-line bg-surface shadow-lg">
                    <p class="px-3 pt-2 pb-1 text-xs text-muted">Vorhandene Firmen</p>
                    <ul>
                        @foreach ($companySuggestions as $suggestion)
                            <li wire:key="{{ $idPrefix }}-company-{{ $suggestion['id'] }}">
                                <button type="button" wire:click="selectCompany({{ $suggestion['id'] }})"
                                    class="block w-full px-3 py-2 text-start text-sm text-ink hover:bg-sunken focus-visible:bg-sunken">
                                    {{ $suggestion['name'] }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <flux:input wire:model="jobTitle" label="Position" required placeholder="z. B. Junior Web Developer" />

        <flux:input wire:model="jobPostingUrl" type="url" label="Link zur Ausschreibung" inputmode="url"
            placeholder="https://" />
    </fieldset>

    <fieldset>
        <legend class="mb-4 text-sm font-semibold text-ink">Details</legend>

        <div class="grid gap-5 sm:grid-cols-2">
            <flux:input wire:model="applicationDate" type="date" label="Bewerbungsdatum" required />

            <flux:input wire:model="desiredSalary" type="number" min="0" step="1" inputmode="numeric"
                label="Gehaltswunsch in €" placeholder="z. B. 48000" />

            <flux:select wire:model="applicationType" label="Bewerbungsart">
                @foreach (\App\Enums\ApplicationType::options() as $value => $label)
                    <flux:select.option :value="$value">{{ $label }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:select wire:model="source" label="Gefunden über">
                @foreach (\App\Enums\ApplicationSource::options() as $value => $label)
                    <flux:select.option :value="$value">{{ $label }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>
    </fieldset>

    <fieldset>
        <legend class="mb-1 text-sm font-semibold text-ink">Ansprechperson</legend>
        <flux:text class="mb-4">Optional. Wird nur gespeichert, wenn ein Name eingetragen ist.</flux:text>

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="relative" wire:keydown.escape="dismissSuggestions">
                <flux:input wire:model.live.debounce.300ms="contactName" label="Name" autocomplete="off"
                    aria-controls="{{ $idPrefix }}-contact-suggestions" />

                @if (count($contactSuggestions) > 0)
                    <div id="{{ $idPrefix }}-contact-suggestions"
                        class="absolute inset-x-0 top-full z-20 mt-1 overflow-hidden rounded-lg border border-line bg-surface shadow-lg">
                        <p class="px-3 pt-2 pb-1 text-xs text-muted">Kontakte bei {{ $companyName }}</p>
                        <ul>
                            @foreach ($contactSuggestions as $suggestion)
                                <li wire:key="{{ $idPrefix }}-contact-{{ $suggestion['id'] }}">
                                    <button type="button" wire:click="selectContact({{ $suggestion['id'] }})"
                                        class="block w-full px-3 py-2 text-start text-sm hover:bg-sunken focus-visible:bg-sunken">
                                        <span class="block text-ink">{{ $suggestion['name'] }}</span>
                                        @if ($suggestion['email'])
                                            <span class="block text-xs text-muted">{{ $suggestion['email'] }}</span>
                                        @endif
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <flux:input wire:model="contactPosition" label="Funktion" placeholder="z. B. HR, Teamleitung" />

            <flux:input wire:model="contactEmail" type="email" label="E-Mail" autocomplete="off" />

            <flux:input wire:model="contactPhone" type="tel" label="Telefon" autocomplete="off" />
        </div>
    </fieldset>

    <fieldset class="space-y-5">
        <legend class="mb-4 text-sm font-semibold text-ink">Notizen und Tags</legend>

        <flux:textarea wire:model="notes" label="Notizen" rows="3"
            placeholder="Was du dir zu dieser Bewerbung merken willst" />

        <flux:input wire:model="tags" label="Tags" description="Mit Komma trennen, z. B. Remote, PHP, Teilzeit" />
    </fieldset>

    <div class="flex flex-col-reverse gap-3 border-t border-line pt-6 sm:flex-row sm:justify-end">
        <flux:modal.close>
            <flux:button variant="ghost" class="w-full sm:w-auto">Abbrechen</flux:button>
        </flux:modal.close>
        <flux:button type="submit" variant="primary" class="w-full sm:w-auto">
            {{ $submitLabel }}
        </flux:button>
    </div>
</form>
