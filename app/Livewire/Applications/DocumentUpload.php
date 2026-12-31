<?php

namespace App\Livewire\Applications;

use App\Enums\DocumentType;
use App\Models\Application;
use App\Models\ApplicationDocument;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class DocumentUpload extends Component
{
    use WithFileUploads;

    public Application $application;

    public ?TemporaryUploadedFile $file = null;

    public string $type = 'lebenslauf';

    /**
     * @return array<string, array<int, mixed>>
     */
    protected function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'type' => ['required', DocumentType::rule()],
        ];
    }

    // Falscher Typ oder zu groß soll sofort nach der Auswahl auffallen, nicht erst beim Hochladen.
    public function updatedFile(): void
    {
        $this->validateOnly('file');
    }

    public function saveDocument(): void
    {
        $this->validate();

        $path = $this->file->store('application-documents/'.$this->application->id, 'local');

        ApplicationDocument::create([
            'application_id' => $this->application->id,
            'type' => $this->type,
            'original_filename' => $this->file->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $this->file->getMimeType(),
            'size' => $this->file->getSize(),
            'uploaded_at' => now(),
        ]);

        $this->reset('file');
        $this->dispatch('document-uploaded');
        Flux::toast(text: 'Dokument hochgeladen.', variant: 'success');
    }

    public function delete(int $documentId): void
    {
        $document = ApplicationDocument::where('application_id', $this->application->id)->findOrFail($documentId);

        Storage::disk('local')->delete($document->path);
        $document->delete();

        $this->dispatch('document-uploaded');
        Flux::toast(text: 'Dokument gelöscht.', variant: 'success');
    }

    public function render(): View
    {
        $documents = $this->application->documents()->latest('uploaded_at')->get();

        return view('livewire.applications.document-upload', [
            'documents' => $documents,
        ]);
    }
}
