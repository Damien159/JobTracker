<x-page title="Unterlagen"
    description="Lebensläufe, Anschreiben und weitere Dateien aus allen Bewerbungen. Hochladen kannst du sie in der jeweiligen Bewerbung.">
    @if (! $hasAny)
        <section class="panel px-6 py-12 sm:px-12">
            <h2 class="text-base font-semibold text-ink">Noch keine Unterlagen</h2>
            <p class="mt-1 max-w-prose text-sm text-muted">Öffne eine Bewerbung und lade im Bereich „Unterlagen“ Lebenslauf oder Anschreiben hoch, oder importiere einen ganzen Bewerbungsordner.</p>
            <div class="mt-5 flex flex-wrap gap-3">
                <flux:button :href="route('applications.index')" wire:navigate>Zu den Bewerbungen</flux:button>
                <flux:button :href="route('applications.import')" wire:navigate variant="ghost" icon="folder-arrow-down">Ordner importieren</flux:button>
            </div>
        </section>
    @else
        <div class="mb-6 grid grid-cols-1 gap-3 sm:grid-cols-[minmax(0,1fr)_12rem] sm:max-w-xl">
            <x-search-field id="document-search" placeholder="Dateiname oder Firma suchen" wire:model.live.debounce.300ms="search" />
            <div>
                <label for="document-type" class="sr-only">Dokumenttyp</label>
                <select id="document-type" wire:model.live="type" class="field">
                    <option value="">Alle Typen</option>
                    @foreach (\App\Enums\DocumentType::options() as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        @if ($documents->isEmpty())
            <p class="panel px-6 py-10 text-center text-sm text-muted">Keine Datei passt zu diesen Filtern.</p>
        @else
            <ul class="panel divide-y divide-line" aria-label="Unterlagen">
                @foreach ($documents as $document)
                    @php $application = $document->application; @endphp
                    <li wire:key="document-{{ $document->id }}" class="flex items-center gap-4 px-5 py-3.5 sm:px-6">
                        <span aria-hidden="true"
                            class="inline-flex h-10 w-9 shrink-0 items-center justify-center rounded-md bg-sunken text-[0.625rem] font-bold text-muted ring-1 ring-line">{{ mb_strtoupper(pathinfo($document->original_filename, PATHINFO_EXTENSION)) }}</span>
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('documents.download', $document->id) }}" class="block truncate text-sm/6 font-medium text-ink hover:text-accent-ink">
                                {{ $document->original_filename }}
                            </a>
                            <p class="truncate text-sm/6 text-muted">
                                {{ \App\Enums\DocumentType::labelFor($document->type) }} für
                                <a href="{{ route('applications.show', $application->id) }}" wire:navigate class="hover:text-ink hover:underline">{{ $application->job_title }} bei {{ $application->company->name }}</a>
                            </p>
                        </div>
                        <span class="hidden shrink-0 text-sm text-muted sm:block">{{ $document->uploaded_at->format('d.m.Y') }}</span>
                        <flux:button size="sm" variant="ghost" icon="arrow-down-tray" :href="route('documents.download', $document->id)"
                            aria-label="{{ $document->original_filename }} herunterladen" />
                    </li>
                @endforeach
            </ul>
        @endif
    @endif
</x-page>
