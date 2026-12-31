<?php

namespace App\Livewire\Applications;

use App\Enums\ApplicationStatus;
use App\Enums\DocumentType;
use App\Models\Application;
use App\Models\Company;
use App\Models\Contact;
use App\Services\CoverLetterParser;
use App\Services\DocumentTextExtractor;
use App\Services\FolderNameParser;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Title('Ordner importieren')]
class Import extends Component
{
    use WithFileUploads;

    /** @var array<int, TemporaryUploadedFile> */
    public array $files = [];

    /** @var array<int, string> */
    public array $types = [];

    public string $folderName = '';

    public bool $analyzed = false;

    public string $companyName = '';

    public string $jobTitle = '';

    public string $applicationDate = '';

    public string $status = 'beworben';

    public string $contactName = '';

    public string $contactEmail = '';

    public string $contactPhone = '';

    public function analyze(): void
    {
        $this->validate($this->fileRules());

        $folder = (new FolderNameParser)->parse($this->folderName);
        $extractor = new DocumentTextExtractor;
        $letter = '';
        $cv = '';
        $this->types = [];

        foreach ($this->files as $index => $file) {
            $type = $this->guessType($file->getClientOriginalName());
            $this->types[$index] = $type;

            if ($type === 'anschreiben' && trim($letter) === '') {
                $letter = $extractor->extract($file->getRealPath(), $file->getClientOriginalExtension());
            }

            if ($type === 'lebenslauf' && trim($cv) === '') {
                $cv = $extractor->extract($file->getRealPath(), $file->getClientOriginalExtension());
            }
        }

        $found = (new CoverLetterParser)->parse($letter, $cv, (string) Auth::user()?->email);

        $this->companyName = $folder['company'];
        $this->applicationDate = $folder['date'] ?? '';
        $this->status = $folder['status'];
        $this->jobTitle = $found['jobTitle'];
        $this->contactName = $found['contactName'];
        $this->contactEmail = $found['contactEmail'];
        $this->contactPhone = $found['contactPhone'];
        $this->analyzed = true;
    }

    public function save(): void
    {
        $this->validate($this->fileRules() + [
            'companyName' => ['required', 'string', 'max:255'],
            'jobTitle' => ['required', 'string', 'max:255'],
            'applicationDate' => ['required', 'date'],
            'status' => ['required', ApplicationStatus::rule()],
            'contactName' => ['nullable', 'string', 'max:255'],
            'contactEmail' => ['nullable', 'email', 'max:255'],
            'contactPhone' => ['nullable', 'string', 'max:255'],
            'types.*' => [DocumentType::rule()],
        ]);

        $company = Company::ownedBy(Auth::id())->where('name', $this->companyName)->first();

        $duplicate = $company && Application::where('user_id', Auth::id())
            ->where('company_id', $company->id)
            ->where('job_title', $this->jobTitle)
            ->whereDate('application_date', $this->applicationDate)
            ->exists();

        if ($duplicate) {
            $this->addError('companyName', 'Diese Bewerbung ist schon erfasst.');

            return;
        }

        $application = DB::transaction(function () use ($company) {
            $company ??= Company::create(['user_id' => Auth::id(), 'name' => $this->companyName]);

            $contact = null;
            if ($this->contactName !== '') {
                $contact = Contact::ownedBy(Auth::id())
                    ->where('company_id', $company->id)
                    ->where('name', $this->contactName)
                    ->first()
                    ?? Contact::create([
                        'user_id' => Auth::id(),
                        'company_id' => $company->id,
                        'name' => $this->contactName,
                        'email' => $this->contactEmail ?: null,
                        'phone' => $this->contactPhone ?: null,
                    ]);
            }

            $application = Application::create([
                'user_id' => Auth::id(),
                'company_id' => $company->id,
                'contact_id' => $contact?->id,
                'job_title' => $this->jobTitle,
                'application_date' => $this->applicationDate,
                'application_type' => 'ausschreibung',
                'source' => 'sonstiges',
            ]);

            $application->statusHistories()->create(['status' => $this->status, 'changed_at' => now()]);

            foreach ($this->files as $index => $file) {
                $application->documents()->create([
                    'type' => $this->types[$index] ?? 'sonstiges',
                    'original_filename' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'size' => $file->getSize(),
                    'path' => $file->store('application-documents/'.$application->id, 'local'),
                    'uploaded_at' => now(),
                ]);
            }

            return $application;
        });

        $this->redirect(route('applications.show', $application->id), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.applications.import');
    }

    /** @return array<string, array<int, string>> */
    private function fileRules(): array
    {
        return [
            'folderName' => ['required', 'string', 'max:255'],
            'files' => ['required', 'array', 'max:20'],
            'files.*' => ['file', 'mimes:pdf,doc,docx', 'max:10240'],
        ];
    }

    private function guessType(string $filename): string
    {
        $name = mb_strtolower($filename);

        return match (true) {
            str_contains($name, 'motivation'), str_contains($name, 'anschreiben') => 'anschreiben',
            str_contains($name, 'lebenslauf'), preg_match('/(?<![a-z])cv(?![a-z])/', $name) === 1 => 'lebenslauf',
            default => 'sonstiges',
        };
    }
}
