<div class="max-w-2xl mx-auto p-6 space-y-6">
    <h1 class="text-2xl font-bold">Ordner importieren</h1>

    <div x-data="{
            over: false,
            busy: false,
            message: '',
            async drop(event) {
                this.over = false;
                const entry = event.dataTransfer.items[0]?.webkitGetAsEntry();
                if (!entry || !entry.isDirectory) {
                    this.message = 'Bitte einen Ordner hineinziehen.';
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
                    this.message = 'Keine PDF- oder Word-Dateien gefunden.';
                    return;
                }
                this.message = '';
                this.busy = true;
                $wire.set('folderName', folder, false);
                $wire.uploadMultiple('files', documents,
                    () => { this.busy = false; $wire.analyze(); },
                    () => { this.busy = false; this.message = 'Upload fehlgeschlagen.'; },
                );
            },
        }"
        @dragover.prevent="over = true" @dragleave="over = false" @drop.prevent="drop($event)"
        :class="over ? 'border-brand-accent' : 'border-gray-300 dark:border-neutral-700'"
        class="border-2 border-dashed rounded-xl p-10 text-center">
        <p class="mb-3">Bewerbungsordner hierher ziehen</p>
        <label class="text-brand-accent text-sm cursor-pointer">
            oder Ordner auswählen
            <input type="file" webkitdirectory multiple class="sr-only" @change="pick($event)">
        </label>
        <p x-show="busy" x-cloak class="text-sm text-gray-500 mt-3">Wird hochgeladen...</p>
        <p x-show="message" x-text="message" x-cloak class="text-sm text-red-600 mt-3"></p>
    </div>

    @foreach ($errors->all() as $error)
        <p class="text-red-600 text-sm">{{ $error }}</p>
    @endforeach

    @if ($analyzed)
        <form wire:submit="save" class="space-y-4">
            <p class="text-sm text-gray-500">Ordner „{{ $folderName }}“ gelesen. Bitte alle Felder prüfen.</p>

            @foreach (['companyName' => 'Firma', 'jobTitle' => 'Jobtitel', 'applicationDate' => 'Bewerbungsdatum', 'contactName' => 'Ansprechperson', 'contactEmail' => 'E-Mail', 'contactPhone' => 'Telefon'] as $field => $label)
                <label class="block text-sm font-medium" wire:key="field-{{ $field }}">
                    {{ $label }}
                    <input type="{{ $field === 'applicationDate' ? 'date' : 'text' }}" wire:model="{{ $field }}"
                        class="mt-1 w-full rounded-lg border-gray-300">
                </label>
            @endforeach

            <label class="block text-sm font-medium">
                Status
                <select wire:model="status" class="mt-1 w-full rounded-lg border-gray-300">
                    <option value="beworben">Beworben</option>
                    <option value="interview">Interview</option>
                    <option value="zusage">Zusage</option>
                    <option value="absage">Absage</option>
                </select>
            </label>

            @foreach ($files as $index => $file)
                <div class="flex items-center justify-between gap-3 text-sm" wire:key="file-{{ $index }}">
                    <span>{{ $file->getClientOriginalName() }}</span>
                    <select wire:model="types.{{ $index }}" class="rounded-lg border-gray-300 text-sm">
                        <option value="lebenslauf">Lebenslauf</option>
                        <option value="anschreiben">Anschreiben</option>
                        <option value="sonstiges">Sonstiges</option>
                    </select>
                </div>
            @endforeach

            <button type="submit" wire:loading.attr="disabled" class="bg-brand-accent text-white px-4 py-2 rounded-lg">
                Bewerbung speichern
            </button>
        </form>
    @endif
</div>
