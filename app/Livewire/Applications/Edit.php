<?php

namespace App\Livewire\Applications;

use App\Models\Application;
use App\Models\Company;
use App\Models\Contact;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class Edit extends Component
{
    public ?int $applicationId = null;

    public string $companyName = '';

    public string $companyWebsite = '';

    /** @var array<int, array{id: int, name: string}> */
    public array $companySuggestions = [];

    public ?int $selectedCompanyId = null;

    public string $contactName = '';

    public string $contactEmail = '';

    public string $contactPhone = '';

    public string $contactPosition = '';

    /** @var array<int, array{id: int, name: string, email: ?string, phone: ?string, position: ?string}> */
    public array $contactSuggestions = [];

    public ?int $selectedContactId = null;

    public string $jobTitle = '';

    public string $applicationDate = '';

    public string $jobPostingUrl = '';

    public string $notes = '';

    public string $tags = '';

    public float|string|null $desiredSalary = null;

    public string $applicationType = 'ausschreibung';

    public string $source = 'linkedin';

    #[On('open-edit-modal')]
    public function loadApplication(int $applicationId): void
    {
        /** @var Application $application */
        $application = Application::where('user_id', Auth::id())
            ->with(['company', 'contact'])
            ->findOrFail($applicationId);

        /** @var Company $company */
        $company = $application->company;

        /** @var Contact|null $contact */
        $contact = $application->contact;

        $this->applicationId = $application->id;
        $this->selectedCompanyId = $application->company_id;
        $this->companyName = $company->name;
        $this->companyWebsite = $company->website ?? '';

        $this->selectedContactId = $application->contact_id;
        $this->contactName = $contact->name ?? '';
        $this->contactEmail = $contact->email ?? '';
        $this->contactPhone = $contact->phone ?? '';
        $this->contactPosition = $contact->position ?? '';

        $this->jobTitle = $application->job_title;
        $this->applicationDate = $application->application_date->format('Y-m-d');
        $this->jobPostingUrl = $application->job_posting_url ?? '';
        $this->notes = $application->notes ?? '';
        $this->tags = $application->tags ?? '';
        $this->desiredSalary = $application->desired_salary;
        $this->applicationType = $application->application_type;
        $this->source = $application->source;
    }

    public function updatedCompanyName(): void
    {
        $this->selectedCompanyId = null;

        if (strlen($this->companyName) < 2) {
            $this->companySuggestions = [];

            return;
        }

        $this->companySuggestions = Company::ownedBy(Auth::id())
            ->where('name', 'like', '%'.$this->companyName.'%')
            ->limit(5)
            ->get(['id', 'name'])
            ->toArray();
    }

    public function selectCompany(int $companyId, string $companyName): void
    {
        $this->selectedCompanyId = $companyId;
        $this->companyName = $companyName;
        $this->companySuggestions = [];
    }

    public function updatedContactName(): void
    {
        $this->selectedContactId = null;

        if ($this->selectedCompanyId === null || strlen($this->contactName) < 2) {
            $this->contactSuggestions = [];

            return;
        }

        $this->contactSuggestions = Contact::ownedBy(Auth::id())
            ->where('company_id', $this->selectedCompanyId)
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

    public function save(): void
    {
        $this->validate([
            'companyName' => ['required', 'string', 'max:255'],
            'contactName' => ['nullable', 'string', 'max:255'],
            'contactEmail' => ['nullable', 'email', 'max:255'],
            'contactPhone' => ['nullable', 'string', 'max:255'],
            'contactPosition' => ['nullable', 'string', 'max:255'],
            'jobTitle' => ['required', 'string', 'max:255'],
            'applicationDate' => ['required', 'date'],
            'jobPostingUrl' => ['nullable', 'url', 'max:255'],
            'desiredSalary' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'applicationType' => ['required', 'in:initiativ,ausschreibung'],
            'source' => ['required', 'in:linkedin,firmenwebsite,karriereportal,empfehlung,sonstiges'],
            'tags' => ['nullable', 'string', 'max:255'],
        ]);

        /** @var Application $application */
        $application = Application::where('user_id', Auth::id())->findOrFail($this->applicationId);

        /** @var Company $company */
        $company = $this->selectedCompanyId
            ? Company::ownedBy(Auth::id())->findOrFail($this->selectedCompanyId)
            : (Company::ownedBy(Auth::id())->where('name', $this->companyName)->first()
                ?? Company::create(['user_id' => Auth::id(), 'name' => $this->companyName, 'website' => $this->companyWebsite ?: null]));

        $contact = null;
        if (! empty($this->contactName)) {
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
        }

        $application->update([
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
        ]);

        $this->dispatch('application-updated');
        Flux::modals()->close();
    }

    public function render(): View
    {
        return view('livewire.applications.edit');
    }
}
