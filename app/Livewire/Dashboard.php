<?php

namespace App\Livewire;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Übersicht')]
class Dashboard extends Component
{
    /** Anzahl der Monate im Verlauf "Bewerbungen pro Monat" */
    private const MONTHS = 6;

    public function toggleReminders(): void
    {
        $user = Auth::user();
        abort_unless($user !== null, 403);

        $user->forceFill(['reminder_emails' => ! $user->reminder_emails])->save();

        Flux::toast(text: $user->reminder_emails ? 'E-Mail-Erinnerungen eingeschaltet.' : 'E-Mail-Erinnerungen ausgeschaltet.', variant: 'success');
    }

    #[On('application-created')]
    public function refreshDashboard(): void
    {
        // Löst nur ein neues Rendern aus; Kennzahlen und Diagramme sind reines HTML
    }

    public function render(): View
    {
        $applications = Application::where('user_id', Auth::id())
            ->with(['company', 'statusHistories'])
            ->get();

        $total = $applications->count();

        $statusCounts = $applications
            ->map(fn (Application $app) => $app->statusHistories->first()->status ?? ApplicationStatus::Beworben->value)
            ->countBy();

        $interviewOrBetter = $statusCounts->only([ApplicationStatus::Interview->value, ApplicationStatus::Zusage->value])->sum();
        $interviewRate = $total > 0 ? (int) round(($interviewOrBetter / $total) * 100) : 0;

        // Pipeline: jede Station mit Anzahl und Anteil, in der Reihenfolge des Ablaufs
        $pipeline = collect(ApplicationStatus::cases())->map(fn (ApplicationStatus $status) => [
            'status' => $status->value,
            'label' => $status->label(),
            'count' => (int) $statusCounts->get($status->value, 0),
            'share' => $total > 0 ? round($statusCounts->get($status->value, 0) / $total * 100, 1) : 0.0,
        ]);

        $recentActivity = ApplicationStatusHistory::query()
            ->whereHas('application', fn ($q) => $q->where('user_id', Auth::id()))
            ->with(['application.company'])
            ->latest('changed_at')
            ->latest('id')
            ->limit(6)
            ->get();

        $awaitingReply = Application::where('user_id', Auth::id())
            ->awaitingReply()
            ->with('company')
            ->oldest('application_date')
            ->get();

        return view('livewire.dashboard', [
            'awaitingReply' => $awaitingReply,
            'total' => $total,
            'statusCounts' => $statusCounts,
            'interviewRate' => $interviewRate,
            'pipeline' => $pipeline,
            'monthly' => $this->monthly($applications),
            'recentActivity' => $recentActivity,
            'recentApplications' => $applications->sortByDesc('application_date')->take(5),
            'reminderDays' => config()->integer('reminders.after_days'),
        ]);
    }

    /**
     * Die letzten Kalendermonate bis heute, auch Monate ohne Bewerbung.
     *
     * @param  EloquentCollection<int, Application>  $applications
     * @return Collection<int, array{key: string, short: string, long: string, count: int}>
     */
    private function monthly(EloquentCollection $applications): Collection
    {
        $perMonth = $applications->countBy(fn (Application $app) => $app->application_date->format('Y-m'));

        return collect(range(self::MONTHS - 1, 0))->map(function (int $back) use ($perMonth) {
            $month = Carbon::now()->startOfMonth()->subMonths($back);

            return [
                'key' => $month->format('Y-m'),
                'short' => $month->translatedFormat('M'),
                'long' => $month->translatedFormat('F Y'),
                'count' => (int) $perMonth->get($month->format('Y-m'), 0),
            ];
        });
    }
}
