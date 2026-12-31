<div wire:key="document-upload-{{ $application->id }}" class="grid gap-6 md:grid-cols-3">
    <section aria-labelledby="documents-heading" class="panel md:col-span-2">
        <h2 id="documents-heading" class="px-5 pt-5 text-base font-semibold text-ink sm:px-6">Unterlagen</h2>

        @if ($documents->isEmpty())
            <p class="px-5 pt-2 pb-6 text-sm text-muted sm:px-6">
                Noch keine Unterlagen. Lade Lebenslauf und Anschreiben hoch, die du für diese Bewerbung verschickt hast.
            </p>
        @else
            <ul class="mt-3 divide-y divide-line border-t border-line">
                @foreach ($documents as $document)
                    @php $extension = mb_strtoupper(pathinfo($document->original_filename, PATHINFO_EXTENSION)); @endphp
                    <li wire:key="document-{{ $document->id }}" class="flex items-center gap-4 px-5 py-3.5 sm:px-6">
                        <span aria-hidden="true"
                            class="inline-flex h-10 w-9 shrink-0 items-center justify-center rounded-md bg-sunken text-[0.625rem] font-bold text-muted ring-1 ring-line">{{ $extension }}</span>
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('documents.download', $document->id) }}" class="block truncate text-sm font-medium text-ink hover:text-accent-ink">
                                {{ $document->original_filename }}
                            </a>
                            <p class="text-sm text-muted">
                                {{ \App\Enums\DocumentType::labelFor($document->type) }},
                                {{ \Illuminate\Support\Number::fileSize($document->size, precision: 0, maxPrecision: 1) }},
                                {{ $document->uploaded_at->format('d.m.Y') }}
                            </p>
                        </div>
                        <flux:button size="sm" variant="ghost" icon="arrow-down-tray" :href="route('documents.download', $document->id)"
                            aria-label="{{ $document->original_filename }} herunterladen" />
                        <flux:button size="sm" variant="ghost" icon="trash" wire:click="delete({{ $document->id }})"
                            wire:confirm="„{{ $document->original_filename }}“ endgültig löschen?"
                            aria-label="{{ $document->original_filename }} löschen" />
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <section aria-labelledby="upload-heading" class="panel p-5 sm:p-6">
        <h2 id="upload-heading" class="text-base font-semibold text-ink">Datei hinzufügen</h2>
        <p class="mt-1 text-sm text-muted">PDF oder Word, höchstens 10 MB.</p>

        <form wire:submit="saveDocument" class="mt-5 space-y-5">
            <flux:select wire:model="type" label="Dokumenttyp">
                @foreach (\App\Enums\DocumentType::options() as $value => $label)
                    <flux:select.option :value="$value">{{ $label }}</flux:select.option>
                @endforeach
            </flux:select>

            <div>
                <label for="document-file-{{ $application->id }}" class="mb-2 block text-sm font-medium text-ink">Datei</label>
                <input id="document-file-{{ $application->id }}" type="file" wire:model="file" wire:key="file-input-{{ $application->id }}"
                    accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                    class="block w-full text-sm text-muted file:me-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-sunken file:px-3 file:py-2 file:text-sm file:font-medium file:text-ink file:ring-1 file:ring-line hover:file:bg-zinc-200 dark:hover:file:bg-zinc-700">
                <p wire:loading wire:target="file" class="mt-2 text-sm text-muted" role="status">Datei wird hochgeladen …</p>
                @error('file')
                    <p class="mt-2 text-sm font-medium text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <flux:button type="submit" variant="primary" class="w-full" wire:loading.attr="disabled" wire:target="file,saveDocument">
                Hochladen
            </flux:button>
        </form>
    </section>
</div>
