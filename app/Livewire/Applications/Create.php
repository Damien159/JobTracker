<?php

namespace App\Livewire\Applications;

use App\Enums\ApplicationStatus;
use App\Livewire\Applications\Concerns\ApplicationForm;
use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Create extends Component
{
    use ApplicationForm;

    public function mount(): void
    {
        $this->applicationDate = now()->format('Y-m-d');
    }

    public function save(): void
    {
        $this->validate($this->applicationRules());

        $company = $this->resolveCompany();
        $contact = $this->resolveContact($company);

        $application = Application::create(['user_id' => Auth::id()] + $this->applicationAttributes($company, $contact));

        ApplicationStatusHistory::create([
            'application_id' => $application->id,
            'status' => ApplicationStatus::Beworben->value,
            'changed_at' => now(),
        ]);

        $this->reset(); // Formular leeren für die nächste Eingabe
        $this->mount(); // Datum wieder auf heute setzen
        $this->dispatch('application-created'); // Übersicht und Liste neu laden
        Flux::modals()->close();
        Flux::toast(text: 'Bewerbung gespeichert.', variant: 'success');
    }

    public function render(): View
    {
        return view('livewire.applications.create');
    }
}
