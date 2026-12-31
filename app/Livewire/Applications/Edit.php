<?php

namespace App\Livewire\Applications;

use App\Livewire\Applications\Concerns\ApplicationForm;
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
    use ApplicationForm;

    public ?int $applicationId = null;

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

        $this->resetErrorBag();
        $this->dismissSuggestions();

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

    public function save(): void
    {
        $this->validate($this->applicationRules());

        /** @var Application $application */
        $application = Application::where('user_id', Auth::id())->findOrFail($this->applicationId);

        $company = $this->resolveCompany();
        $contact = $this->resolveContact($company);

        $application->update($this->applicationAttributes($company, $contact));

        $this->dispatch('application-updated');
        Flux::modals()->close();
        Flux::toast(text: 'Änderungen gespeichert.', variant: 'success');
    }

    public function render(): View
    {
        return view('livewire.applications.edit');
    }
}
