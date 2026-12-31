<?php

namespace App\Livewire\Applications\Concerns;

use App\Enums\ApplicationSource;
use App\Enums\ApplicationType;
use App\Models\Company;
use App\Models\Contact;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

/**
 * Felder, Vorschläge und Speicherlogik, die "Neue Bewerbung" und "Bewerbung bearbeiten" teilen.
 */
trait ApplicationForm
{
    // Firma
    public string $companyName = '';

    public string $companyWebsite = '';

    /** @var array<int, array{id: int, name: string}> */
    public array $companySuggestions = [];

    public ?int $selectedCompanyId = null;

    // Ansprechperson
    public string $contactName = '';

    public string $contactEmail = '';

    public string $contactPhone = '';

    public string $contactPosition = '';

    /** @var array<int, array{id: int, name: string, email: ?string, phone: ?string, position: ?string}> */
    public array $contactSuggestions = [];

    public ?int $selectedContactId = null;

    // Bewerbung
    public string $jobTitle = '';

    public string $applicationDate = '';

    public string $jobPostingUrl = '';

    public string $notes = '';

    public string $tags = '';

    public float|string|null $desiredSalary = null;

    public string $applicationType = 'ausschreibung';

    public string $source = 'linkedin';

    // Wird bei jeder Eingabe im Firmenfeld ausgelöst (entprellt)
    public function updatedCompanyName(): void
    {
        $this->selectedCompanyId = null; // vorherige Auswahl verwerfen, falls der Name geändert wird
        $this->resetValidation('companyName');

        if (mb_strlen($this->companyName) < 2) {
            $this->companySuggestions = [];

            return;
        }

        $this->companySuggestions = Company::ownedBy(Auth::id())
            ->where('name', 'like', '%'.$this->companyName.'%')
            ->orderBy('name')
            ->limit(5)
            ->get(['id', 'name'])
            ->toArray();
    }

    public function selectCompany(int $companyId): void
    {
        /** @var Company $company */
        $company = Company::ownedBy(Auth::id())->findOrFail($companyId);

        $this->selectedCompanyId = $company->id;
        $this->companyName = $company->name;
        $this->companySuggestions = [];

        // Kontakte dieser Firma gleich zur Auswahl anbieten
        $this->contactSuggestions = $this->contactQuery()->limit(5)->get(['id', 'name', 'email', 'phone', 'position'])->toArray();
    }

    public function updatedContactName(): void
    {
        $this->selectedContactId = null;

        if ($this->selectedCompanyId === null || mb_strlen($this->contactName) < 2) {
            $this->contactSuggestions = [];

            return;
        }

        $this->contactSuggestions = $this->contactQuery()
            ->where('name', 'like', '%'.$this->contactName.'%')
            ->limit(5)
            ->get(['id', 'name', 'email', 'phone', 'position'])
            ->toArray();
    }

    public function selectContact(int $contactId): void
    {
        /** @var Contact $contact */
        $contact = Contact::ownedBy(Auth::id())->findOrFail($contactId);

        $this->selectedContactId = $contact->id;
        $this->contactName = $contact->name;
        $this->contactEmail = $contact->email ?? '';
        $this->contactPhone = $contact->phone ?? '';
        $this->contactPosition = $contact->position ?? '';
        $this->contactSuggestions = [];
    }

    public function dismissSuggestions(): void
    {
        $this->companySuggestions = [];
        $this->contactSuggestions = [];
    }

    /** @return array<string, array<int, string>> */
    protected function applicationRules(): array
    {
        return [
            'companyName' => ['required', 'string', 'max:255'],
            'contactName' => ['nullable', 'string', 'max:255'],
            'contactEmail' => ['nullable', 'email', 'max:255'],
            'contactPhone' => ['nullable', 'string', 'max:255'],
            'contactPosition' => ['nullable', 'string', 'max:255'],
            'jobTitle' => ['required', 'string', 'max:255'],
            'applicationDate' => ['required', 'date'],
            'jobPostingUrl' => ['nullable', 'url', 'max:255'],
            'desiredSalary' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'applicationType' => ['required', ApplicationType::rule()],
            'source' => ['required', ApplicationSource::rule()],
            'notes' => ['nullable', 'string', 'max:10000'],
            'tags' => ['nullable', 'string', 'max:255'],
        ];
    }

    /** Firma: die gewählte verwenden, sonst eine gleichnamige, sonst neu anlegen (find-or-create) */
    protected function resolveCompany(): Company
    {
        if ($this->selectedCompanyId) {
            /** @var Company */
            return Company::ownedBy(Auth::id())->findOrFail($this->selectedCompanyId);
        }

        return Company::ownedBy(Auth::id())->where('name', $this->companyName)->first()
            ?? Company::create([
                'user_id' => Auth::id(),
                'name' => $this->companyName,
                'website' => $this->companyWebsite ?: null,
            ]);
    }

    /** Ansprechperson nur speichern, wenn ein Name angegeben ist */
    protected function resolveContact(Company $company): ?Contact
    {
        if (trim($this->contactName) === '') {
            return null;
        }

        // Ein Kontakt wird nur wiederverwendet, wenn er zur gewählten Firma gehört
        $contact = $this->selectedContactId
            ? Contact::ownedBy(Auth::id())->where('company_id', $company->id)->find($this->selectedContactId)
            : null;

        $contact ??= new Contact(['user_id' => Auth::id(), 'company_id' => $company->id]);

        $contact->fill([
            'name' => $this->contactName,
            'email' => $this->contactEmail ?: null,
            'phone' => $this->contactPhone ?: null,
            'position' => $this->contactPosition ?: null,
        ])->save();

        return $contact;
    }

    /** @return array<string, mixed> */
    protected function applicationAttributes(Company $company, ?Contact $contact): array
    {
        return [
            'company_id' => $company->id,
            'contact_id' => $contact?->id,
            'job_title' => $this->jobTitle,
            'application_date' => $this->applicationDate,
            'job_posting_url' => $this->jobPostingUrl ?: null,
            'notes' => $this->notes ?: null,
            'tags' => $this->tags ?: null,
            'desired_salary' => $this->desiredSalary !== null && $this->desiredSalary !== '' ? (float) $this->desiredSalary : null,
            'application_type' => $this->applicationType,
            'source' => $this->source,
        ];
    }

    /** @return Builder<Contact> */
    private function contactQuery(): Builder
    {
        return Contact::ownedBy(Auth::id())
            ->where('company_id', $this->selectedCompanyId)
            ->orderBy('name');
    }
}
