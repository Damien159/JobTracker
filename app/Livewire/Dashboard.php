<?php

namespace App\Livewire;

use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Übersicht')]
class Dashboard extends Component
{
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
        // Löst nur ein neues Rendern aus
    }

    public function render(): View
    {
        $applications = Application::where('user_id', Auth::id())
            ->with('statusHistories')
            ->get();

        $total = $applications->count();

        $statusCounts = $applications
            ->map(fn ($app) => $app->statusHistories->first()->status ?? 'beworben')
            ->countBy();

        $interviewOrBetter = $statusCounts->only(['interview', 'zusage'])->sum();
        $interviewRate = $total > 0 ? round(($interviewOrBetter / $total) * 100) : 0;

        $monthlyData = $applications
            ->groupBy(fn ($app) => $app->application_date->format('Y-m'))
            ->map->count()
            ->sortKeys()
            ->slice(-6);

        $recentActivity = ApplicationStatusHistory::query()
            ->whereHas('application', fn ($q) => $q->where('user_id', Auth::id()))
            ->with(['application.company'])
            ->latest('changed_at')
            ->limit(5)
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
            'monthlyLabels' => $monthlyData->keys(),
            'monthlyValues' => $monthlyData->values(),
            'recentActivity' => $recentActivity,
            'recentApplications' => $applications->sortByDesc('application_date')->take(5),
        ]);
    }
}
