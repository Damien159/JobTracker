<?php

namespace App\Livewire\Applications;

use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class Index extends Component
{
    public string $search = '';

    public string $statusFilter = '';

    public string $sortBy = 'date';

    public string $sourceFilter = '';

    public string $period = '';

    #[On('application-created')]
    public function refreshList(): void
    {
        //
    }

    public function updateStatus(int $applicationId, string $newStatus): void
    {
        abort_unless(in_array($newStatus, ['beworben', 'interview', 'zusage', 'absage'], true), 422);

        $application = Application::where('user_id', Auth::id())->findOrFail($applicationId);

        ApplicationStatusHistory::create([
            'application_id' => $application->id,
            'status' => $newStatus,
            'changed_at' => now(),
        ]);
    }

    public function render(): View
    {
        return view('livewire.applications.index', [
            'applications' => $this->filteredApplications()->get(),
        ]);
    }

    /** @return Builder<Application> */
    private function filteredApplications(): Builder
    {
        return Application::query()
            ->where('applications.user_id', Auth::id())
            ->with(['company', 'statusHistories'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('job_title', 'like', '%'.$this->search.'%')
                        ->orWhereHas('company', fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'));
                });
            })
            ->when($this->sourceFilter, fn ($q) => $q->where('source', $this->sourceFilter))
            ->when(in_array($this->period, ['30', '90', '365'], true), fn ($q) => $q->whereDate('application_date', '>=', now()->subDays((int) $this->period)))
            ->when($this->statusFilter, function ($query) {
                $query->whereHas('statusHistories', function ($q) {
                    $q->where('status', $this->statusFilter)
                        ->whereIn('id', function ($sub) {
                            $sub->selectRaw('MAX(id)')
                                ->from('application_status_histories')
                                ->groupBy('application_id');
                        });
                });
            })
            ->when($this->sortBy === 'company', fn ($q) => $q->join('companies', 'companies.id', '=', 'applications.company_id')->orderBy('companies.name')->select('applications.*'))
            ->when($this->sortBy === 'date', fn ($q) => $q->latest('application_date'));
    }
}
