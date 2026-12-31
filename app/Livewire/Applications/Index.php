<?php

namespace App\Livewire\Applications;

use App\Enums\ApplicationSource;
use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Title('Bewerbungen')]
class Index extends Component
{
    // Filter stehen in der URL, damit "Zurück" von der Detailseite sie behält
    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'status', except: '')]
    public string $statusFilter = '';

    #[Url(as: 'sort', except: 'date')]
    public string $sortBy = 'date';

    #[Url(as: 'quelle', except: '')]
    public string $sourceFilter = '';

    #[Url(as: 'zeitraum', except: '')]
    public string $period = '';

    public function resetFilters(): void
    {
        $this->reset('search', 'statusFilter', 'sourceFilter', 'period');
    }

    public function hasFilters(): bool
    {
        return $this->search !== '' || $this->statusFilter !== '' || $this->sourceFilter !== '' || $this->period !== '';
    }

    public function mount(): void
    {
        // Rückmeldung nach einer Weiterleitung, z. B. nach dem Löschen auf der Detailseite
        if (session()->has('toast')) {
            Flux::toast(text: (string) session('toast'), variant: 'success');
        }
    }

    #[On('application-created')]
    public function refreshList(): void
    {
        //
    }

    public function updateStatus(int $applicationId, string $newStatus): void
    {
        abort_unless(ApplicationStatus::tryFrom($newStatus) !== null, 422);

        $application = Application::where('user_id', Auth::id())->findOrFail($applicationId);

        ApplicationStatusHistory::create([
            'application_id' => $application->id,
            'status' => $newStatus,
            'changed_at' => now(),
        ]);

        Flux::toast(text: 'Status auf „'.ApplicationStatus::labelFor($newStatus).'“ gesetzt.', variant: 'success');
    }

    public function export(): StreamedResponse
    {
        $applications = $this->filteredApplications()->get();

        return response()->streamDownload(function () use ($applications) {
            $out = fopen('php://output', 'w');

            if ($out === false) {
                return;
            }

            fwrite($out, "\xEF\xBB\xBF"); // damit Excel Umlaute erkennt

            $this->writeRow($out, ['Firma', 'Position', 'Status', 'Beworben am', 'Quelle', 'Kontakt', 'Tags']);

            foreach ($applications as $application) {
                $this->writeRow($out, [
                    $application->company->name,
                    $application->job_title,
                    ApplicationStatus::labelFor($application->statusHistories->first()->status ?? 'beworben'),
                    $application->application_date->format('d.m.Y'),
                    ApplicationSource::labelFor($application->source),
                    $application->contact->name ?? '',
                    $application->tags ?? '',
                ]);
            }

            fclose($out);
        }, 'bewerbungen.csv', ['Content-Type' => 'text/csv']);
    }

    /**
     * @param  resource  $out
     * @param  array<int, string>  $row
     */
    private function writeRow($out, array $row): void
    {
        // Zellen dürfen in Excel nicht als Formel ausgeführt werden
        $safe = array_map(fn (string $value) => preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value, $row);

        fputcsv($out, $safe, ';', '"', '');
    }

    public function render(): View
    {
        return view('livewire.applications.index', [
            'applications' => $this->filteredApplications()->get(),
            'hasAny' => Application::where('user_id', Auth::id())->exists(),
        ]);
    }

    /** @return Builder<Application> */
    private function filteredApplications(): Builder
    {
        return Application::query()
            ->where('applications.user_id', Auth::id())
            ->with(['company', 'contact', 'statusHistories'])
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
