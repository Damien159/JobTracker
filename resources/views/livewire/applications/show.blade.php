@php
    $currentStatus = $application->statusHistories->first()?->status ?? 'beworben';
    $tagList = $application->tags ? array_values(array_filter(array_map('trim', explode(',', $application->tags)))) : [];
    $contact = $application->contact;
@endphp

<div x-data="{
        tab: 'uebersicht',
        tabs: ['uebersicht', 'unterlagen'],
        move(step) {
            const next = this.tabs[(this.tabs.indexOf(this.tab) + step + this.tabs.length) % this.tabs.length];
            this.tab = next;
            this.$nextTick(() => this.$refs['tab-' + next].focus());
        },
    }">
    <x-page :title="$application->job_title" :description="$application->company->name" width="max-w-5xl">
        <x-slot:before>
            <a href="{{ route('applications.index') }}" wire:navigate
                class="inline-flex items-center gap-1.5 text-sm text-muted hover:text-ink">
                <flux:icon name="arrow-left" variant="micro" class="size-4" />
                Bewerbungen
            </a>
        </x-slot:before>

        <x-slot:actions>
            <div class="relative" data-status="{{ \App\Enums\ApplicationStatus::toneFor($currentStatus) }}">
                <label for="detail-status" class="sr-only">Status</label>
                <select id="detail-status" wire:change="updateStatus($event.target.value)"
                    class="status-select h-10 ps-4 pe-9 text-sm">
                    @foreach (\App\Enums\ApplicationStatus::options() as $value => $label)
                        <option value="{{ $value }}" @selected($currentStatus === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <flux:icon name="chevron-down" variant="micro" class="pointer-events-none absolute end-3 top-1/2 size-4 -translate-y-1/2" style="color: var(--st-fg)" />
            </div>

            <flux:modal.trigger name="edit-application">
                <flux:button icon="pencil-square"
                    wire:click="$dispatch('open-edit-modal', { applicationId: {{ $application->id }} })">
                    Bearbeiten
                </flux:button>
            </flux:modal.trigger>

            <flux:modal.trigger name="delete-confirm">
                {{-- auf schmalen Bildschirmen nur das Symbol, sonst rutscht der Button allein in eine zweite Zeile --}}
                <flux:button variant="ghost" icon="trash" title="Löschen"><span class="max-sm:sr-only">Löschen</span></flux:button>
            </flux:modal.trigger>
        </x-slot:actions>

        {{-- Eckdaten --}}
        <dl class="panel grid grid-cols-2 gap-x-6 gap-y-5 p-5 sm:p-6 md:grid-cols-4">
            <div>
                <dt class="text-sm text-muted">Beworben am</dt>
                <dd class="mt-1 font-medium text-ink">
                    <time datetime="{{ $application->application_date->toDateString() }}">{{ $application->application_date->format('d.m.Y') }}</time>
                </dd>
            </div>
            <div>
                <dt class="text-sm text-muted">Gefunden über</dt>
                <dd class="mt-1 font-medium text-ink">{{ \App\Enums\ApplicationSource::labelFor($application->source) }}</dd>
            </div>
            <div>
                <dt class="text-sm text-muted">Bewerbungsart</dt>
                <dd class="mt-1 font-medium text-ink">{{ \App\Enums\ApplicationType::labelFor($application->application_type) }}</dd>
            </div>
            <div>
                <dt class="text-sm text-muted">Gehaltswunsch</dt>
                <dd class="mt-1 font-medium text-ink">
                    {{ $application->desired_salary ? number_format((float) $application->desired_salary, 0, ',', '.').' €' : '–' }}
                </dd>
            </div>
            @if ($application->job_posting_url)
                <div class="col-span-2 md:col-span-4">
                    <dt class="sr-only">Ausschreibung</dt>
                    <dd>
                        <a href="{{ $application->job_posting_url }}" target="_blank" rel="noopener noreferrer"
                            class="link inline-flex items-center gap-1.5 text-sm">
                            Ausschreibung öffnen
                            <flux:icon name="arrow-top-right-on-square" variant="micro" class="size-4" />
                            <span class="sr-only">(öffnet in neuem Tab)</span>
                        </a>
                    </dd>
                </div>
            @endif
        </dl>

        {{-- Tabs --}}
        <div role="tablist" aria-label="Bereiche der Bewerbung" class="mt-8 flex gap-6 border-b border-line"
            @keydown.arrow-right.prevent="move(1)" @keydown.arrow-left.prevent="move(-1)">
            <button type="button" role="tab" id="tab-uebersicht" x-ref="tab-uebersicht" aria-controls="panel-uebersicht"
                :aria-selected="tab === 'uebersicht'" :tabindex="tab === 'uebersicht' ? 0 : -1" @click="tab = 'uebersicht'"
                class="-mb-px border-b-2 border-transparent pb-3 text-sm font-medium text-muted hover:text-ink aria-selected:border-brand-accent aria-selected:text-ink"
                aria-selected="true">
                Übersicht
            </button>
            <button type="button" role="tab" id="tab-unterlagen" x-ref="tab-unterlagen" aria-controls="panel-unterlagen"
                :aria-selected="tab === 'unterlagen'" :tabindex="tab === 'unterlagen' ? 0 : -1" @click="tab = 'unterlagen'"
                class="-mb-px border-b-2 border-transparent pb-3 text-sm font-medium text-muted hover:text-ink aria-selected:border-brand-accent aria-selected:text-ink"
                aria-selected="false" tabindex="-1">
                Unterlagen <span class="tabular text-muted">({{ $application->documents_count }})</span>
            </button>
        </div>

        {{-- Übersicht --}}
        <div id="panel-uebersicht" role="tabpanel" aria-labelledby="tab-uebersicht" x-show="tab === 'uebersicht'"
            class="mt-6 grid gap-6 md:grid-cols-3">
            <div class="space-y-6 md:col-span-2">
                <section aria-labelledby="history-heading" class="panel p-5 sm:p-6">
                    <h2 id="history-heading" class="text-base font-semibold text-ink">Verlauf</h2>

                    @if ($application->statusHistories->isEmpty())
                        <p class="mt-3 text-sm text-muted">Noch kein Status festgehalten. Wähle oben einen Status, um den Verlauf zu beginnen.</p>
                    @else
                        <ol class="mt-5 space-y-5 border-s border-line ps-5">
                            @foreach ($application->statusHistories as $history)
                                <li wire:key="history-{{ $history->id }}" class="relative" data-status="{{ \App\Enums\ApplicationStatus::toneFor($history->status) }}">
                                    <span class="status-dot absolute top-1.5 -start-[1.5625rem] ring-4 ring-surface" aria-hidden="true"></span>
                                    <p class="text-sm font-medium text-ink">{{ \App\Enums\ApplicationStatus::labelFor($history->status) }}</p>
                                    <p class="text-sm text-muted">
                                        <time datetime="{{ $history->changed_at->toIso8601String() }}">{{ $history->changed_at->translatedFormat('j. F Y') }}</time>
                                    </p>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </section>

                <section aria-labelledby="notes-heading" class="panel p-5 sm:p-6">
                    <h2 id="notes-heading" class="text-base font-semibold text-ink">Notizen</h2>
                    @if ($application->notes)
                        <p class="mt-3 max-w-prose text-sm leading-relaxed whitespace-pre-line text-ink">{{ $application->notes }}</p>
                    @else
                        <p class="mt-3 text-sm text-muted">Keine Notizen. Über „Bearbeiten“ kannst du festhalten, was du dir merken willst.</p>
                    @endif
                </section>
            </div>

            <div class="space-y-6">
                <section aria-labelledby="contact-heading" class="panel p-5 sm:p-6">
                    <h2 id="contact-heading" class="text-base font-semibold text-ink">Ansprechperson</h2>
                    @if ($contact)
                        <div class="mt-4 flex items-center gap-3">
                            <x-company-mark :name="$contact->name" />
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-ink">{{ $contact->name }}</p>
                                @if ($contact->position)
                                    <p class="truncate text-sm text-muted">{{ $contact->position }}</p>
                                @endif
                            </div>
                        </div>
                        <ul class="mt-4 space-y-2 text-sm">
                            @if ($contact->email)
                                <li class="flex items-center gap-2">
                                    <flux:icon name="envelope" variant="micro" class="size-4 shrink-0 text-muted" />
                                    <a href="mailto:{{ $contact->email }}" class="link truncate">{{ $contact->email }}</a>
                                </li>
                            @endif
                            @if ($contact->phone)
                                <li class="flex items-center gap-2">
                                    <flux:icon name="phone" variant="micro" class="size-4 shrink-0 text-muted" />
                                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $contact->phone) }}" class="link">{{ $contact->phone }}</a>
                                </li>
                            @endif
                        </ul>
                    @else
                        <p class="mt-3 text-sm text-muted">Keine Ansprechperson eingetragen.</p>
                    @endif
                </section>

                @if ($tagList !== [])
                    <section aria-labelledby="tags-heading" class="panel p-5 sm:p-6">
                        <h2 id="tags-heading" class="text-base font-semibold text-ink">Tags</h2>
                        <ul class="mt-3 flex flex-wrap gap-2">
                            @foreach ($tagList as $tag)
                                <li class="rounded-md bg-sunken px-2 py-1 text-xs font-medium text-ink ring-1 ring-line">{{ $tag }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>
        </div>

        {{-- Unterlagen --}}
        <div id="panel-unterlagen" role="tabpanel" aria-labelledby="tab-unterlagen" x-show="tab === 'unterlagen'" x-cloak
            class="mt-6">
            <livewire:applications.document-upload :application="$application" :key="'document-upload-'.$application->id" />
        </div>
    </x-page>

    <flux:modal name="edit-application" class="w-full md:max-w-2xl">
        <livewire:applications.edit />
    </flux:modal>

    <flux:modal name="delete-confirm" class="w-full md:max-w-md">
        <div class="space-y-5">
            <div>
                <flux:heading size="lg" level="2">Bewerbung löschen?</flux:heading>
                <flux:text class="mt-2">
                    „{{ $application->job_title }}“ bei {{ $application->company->name }} wird mit Verlauf und allen
                    Unterlagen endgültig gelöscht. Das lässt sich nicht rückgängig machen.
                </flux:text>
            </div>
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <flux:modal.close>
                    <flux:button variant="ghost" class="w-full sm:w-auto">Abbrechen</flux:button>
                </flux:modal.close>
                <flux:button variant="danger" wire:click="delete" class="w-full sm:w-auto">Endgültig löschen</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
