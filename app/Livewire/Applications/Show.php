<?php

namespace App\Livewire\Applications;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Company;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class Show extends Component
{
    public Application $application;

    public function mount(int $applicationId): void
    {
        $this->application = Application::query()
            ->where('user_id', Auth::id())
            ->findOrFail($applicationId);

        $this->loadRelations();
    }

    #[On('application-updated')]
    #[On('document-uploaded')]
    public function refresh(): void
    {
        $this->application->refresh();
        $this->loadRelations();
    }

    public function updateStatus(string $newStatus): void
    {
        $status = ApplicationStatus::tryFrom($newStatus);
        abort_if($status === null, 422);

        if ($this->application->statusHistories->first()?->status === $status->value) {
            return;
        }

        $this->application->recordStatus($status);
        $this->refresh();

        Flux::toast(text: 'Status auf „'.$status->label().'“ gesetzt.', variant: 'success');
    }

    public function delete(): void
    {
        $this->application->delete();

        session()->flash('toast', 'Bewerbung gelöscht.');
        $this->redirect(route('applications.index'), navigate: true);
    }

    public function render(): View
    {
        /** @var Company $company */
        $company = $this->application->company;

        return view('livewire.applications.show')
            ->title($this->application->job_title.' bei '.$company->name);
    }

    private function loadRelations(): void
    {
        $this->application->load(['company', 'contact', 'statusHistories'])->loadCount('documents');
    }
}
