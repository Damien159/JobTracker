<x-page title="Ordner importieren" width="max-w-3xl"
    description="Zieh einen Bewerbungsordner hierher. JobTracker liest Firma, Datum und Status aus dem Ordnernamen, Position und Ansprechperson aus dem Anschreiben.">
    <x-slot:before>
        <a href="{{ route('applications.index') }}" wire:navigate
            class="inline-flex items-center gap-1.5 text-sm text-muted hover:text-ink">
            <flux:icon name="arrow-left" variant="micro" class="size-4" />
            Bewerbungen
        </a>
    </x-slot:before>

    <div x-data="{
            over: false,
            busy: false,
            message: '',
            async drop(event) {
                this.over = false;
                const entry = event.dataTransfer.items[0]?.webkitGetAsEntry();
                if (!entry || !entry.isDirectory) {
                    this.message = 'Bitte einen Ordner hineinziehen, keine einzelne Datei.';
                    return;
                }
                const reader = entry.createReader();
                const entries = [];
                let batch;
                do {
                    batch = await new Promise((ok, fail) => reader.readEntries(ok, fail));
                    entries.push(...batch);
                } while (batch.length);
                const files = await Promise.all(entries.filter(e => e.isFile).map(e => new Promise((ok, fail) => e.file(ok, fail))));
                this.upload(entry.name, files);
            },
            pick(event) {
                const all = Array.from(event.target.files);
                if (!all.length) return;
                const folder = all[0].webkitRelativePath.split('/')[0];
                this.upload(folder, all.filter(f => f.webkitRelativePath.split('/').length === 2));
                event.target.value = '';
            },
            upload(folder, files) {
                const documents = files.filter(f => /\.(pdf|docx?)$/i.test(f.name));
                if (!documents.length) {
                    this.message = 'Im Ordner liegen keine PDF- oder Word-Dateien.';
                    return;
                }
                this.message = '';
                this.busy = true;
                $wire.set('folderName', folder, false);
                $wire.uploadMultiple('files', documents,
                    () => { this.busy = false; $wire.analyze(); },
                    () => { this.busy = false; this.message = 'Upload fehlgeschlagen. Prüfe, ob jede Datei kleiner als 10 MB ist.'; },
                );
            },
        }"
        @dragover.prevent="over = true" @dragleave="over = false" @drop.prevent="drop($event)"
        :class="over ? 'border-brand-accent bg-brand-accent/5' : 'border-line'"
        class="rounded-xl border-2 border-dashed bg-surface px-6 py-12 text-center transition-colors">
        <flux:icon name="folder-arrow-down" class="mx-auto size-10 text-muted" />
        <p class="mt-4 text-base font-medium text-ink">Bewerbungsordner hierher ziehen</p>
        <p class="mt-1 text-sm text-muted">z. B. „Alpenbyte GmbH 01.09.2026 Interview“ mit Lebenslauf und Anschreiben</p>

        <label class="mt-6 inline-flex cursor-pointer items-center gap-2 rounded-lg bg-zinc-800/5 px-4 py-2.5 text-sm font-medium text-ink ring-1 ring-line hover:bg-zinc-800/10 focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-brand-accent dark:bg-white/5 dark:hover:bg-white/10">
            <flux:icon name="folder-open" variant="micro" class="size-4" />
            Ordner auswählen
            <input type="file" webkitdirectory multiple class="sr-only" @change="pick($event)">
        </label>

        <p x-show="busy" x-cloak role="status" class="mt-4 text-sm text-muted">Dateien werden hochgeladen …</p>
        <p wire:loading wire:target="analyze" role="status" class="mt-4 text-sm text-muted">Unterlagen werden gelesen …</p>
        <p x-show="message" x-text="message" x-cloak role="alert" class="mt-4 text-sm font-medium text-red-600 dark:text-red-400"></p>
    </div>

    @if ($errors->any() && ! $analyzed)
        <div role="alert" class="mt-4 space-y-1 text-sm font-medium text-red-600 dark:text-red-400">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if ($analyzed)
        <form wire:submit="save" class="panel mt-8 space-y-8 p-5 sm:p-7" novalidate>
            <div>
                <h2 class="text-base font-semibold text-ink">Werte prüfen</h2>
                <p class="mt-1 text-sm text-muted">Aus „{{ $folderName }}“ gelesen. Korrigiere, was nicht stimmt, und speichere dann.</p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <flux:input wire:model="companyName" label="Firma" required />
                <flux:input wire:model="jobTitle" label="Position" required
                    :description="$jobTitle === '' ? 'Im Anschreiben stand keine Zeile „Bewerbung als …“.' : null" />
                <flux:input wire:model="applicationDate" type="date" label="Bewerbungsdatum" required />
                <flux:select wire:model="status" label="Status">
                    @foreach (\App\Enums\ApplicationStatus::options() as $value => $label)
                        <flux:select.option :value="$value">{{ $label }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:input wire:model="contactName" label="Ansprechperson" />
                <flux:input wire:model="contactEmail" type="email" label="E-Mail" />
                <flux:input wire:model="contactPhone" type="tel" label="Telefon" />
            </div>

            <fieldset>
                <legend class="text-sm font-semibold text-ink">Dateien</legend>
                <ul class="mt-3 divide-y divide-line rounded-lg border border-line">
                    @foreach ($files as $index => $file)
                        <li wire:key="file-{{ $index }}" class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">
                            <span class="min-w-0 truncate text-sm text-ink">{{ $file->getClientOriginalName() }}</span>
                            <label for="import-type-{{ $index }}" class="sr-only">Dokumenttyp für {{ $file->getClientOriginalName() }}</label>
                            <select id="import-type-{{ $index }}" wire:model="types.{{ $index }}" class="field h-9 w-40">
                                @foreach (\App\Enums\DocumentType::options() as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </li>
                    @endforeach
                </ul>
            </fieldset>

            <div class="flex justify-end border-t border-line pt-6">
                <flux:button type="submit" variant="primary">Bewerbung speichern</flux:button>
            </div>
        </form>
    @endif
</x-page>
