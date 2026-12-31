@php
    $firstName = \Illuminate\Support\Str::before(trim(auth()->user()->name), ' ');
    $waitingCount = $awaitingReply->count();
    $summary = match (true) {
        $total === 0 => 'Hier siehst du, wo deine Bewerbungen stehen und wo du nachfassen solltest.',
        $waitingCount === 1 => '1 Bewerbung wartet seit über '.$reminderDays.' Tagen auf eine Antwort.',
        $waitingCount > 1 => $waitingCount.' Bewerbungen warten seit über '.$reminderDays.' Tagen auf eine Antwort.',
        default => 'Alle Bewerbungen der letzten '.$reminderDays.' Tage sind beantwortet oder noch frisch.',
    };
    $monthlyMax = max(1, $monthly->max('count'));
@endphp

<x-page :title="'Hallo, '.$firstName" :description="$summary">
    <x-slot:actions>
        <flux:modal.trigger name="create-application-dashboard">
            <flux:button variant="primary" icon="plus">Neue Bewerbung</flux:button>
        </flux:modal.trigger>
    </x-slot:actions>

    @if ($total === 0)
        {{-- Erster Besuch: eine klare Einladung statt leerer Diagramme --}}
        <section class="panel px-6 py-12 sm:px-12 sm:py-16">
            <div class="max-w-lg">
                <h2 class="text-lg font-semibold text-ink">Leg deine erste Bewerbung an</h2>
                <p class="mt-2 text-sm text-muted">
                    Erfasse Firma, Position und Ansprechperson. Wenn du deine Unterlagen schon in Ordnern sammelst,
                    importiere einen Bewerbungsordner: JobTracker liest Firma, Datum und Status aus dem Ordnernamen.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <flux:modal.trigger name="create-application-dashboard">
                        <flux:button variant="primary" icon="plus">Neue Bewerbung</flux:button>
                    </flux:modal.trigger>
                    <flux:button :href="route('applications.import')" wire:navigate icon="folder-arrow-down">
                        Ordner importieren
                    </flux:button>
                </div>
            </div>
        </section>
    @else
        {{-- Pipeline: wie sich alle Bewerbungen auf die Stationen verteilen --}}
        <section aria-labelledby="pipeline-heading" class="panel p-5 sm:p-7">
            <div class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-1">
                <h2 id="pipeline-heading" class="text-base font-semibold text-ink">
                    {{ $total }} {{ $total === 1 ? 'Bewerbung' : 'Bewerbungen' }}
                </h2>
                <p class="text-sm text-muted">
                    Interview-Rate <span class="tabular font-semibold text-ink">{{ $interviewRate }} %</span>
                </p>
            </div>

            <div class="mt-5 flex h-3 gap-0.5 overflow-hidden rounded-full bg-sunken" aria-hidden="true">
                @foreach ($pipeline as $stage)
                    @if ($stage['count'] > 0)
                        <div data-status="{{ $stage['status'] }}" class="h-full transition-[width] duration-500"
                            style="width: {{ $stage['share'] }}%; background: var(--st-solid)"></div>
                    @endif
                @endforeach
            </div>

            <dl class="mt-6 grid grid-cols-2 gap-x-6 gap-y-5 sm:grid-cols-4">
                @foreach ($pipeline as $stage)
                    <div wire:key="stage-{{ $stage['status'] }}">
                        <dt class="flex items-center gap-2 text-sm text-muted" data-status="{{ $stage['status'] }}">
                            <span class="status-dot" aria-hidden="true"></span>
                            {{ $stage['label'] }}
                        </dt>
                        <dd class="mt-1.5 flex items-baseline gap-2">
                            <span class="tabular text-4xl font-semibold tracking-tight text-ink">{{ $stage['count'] }}</span>
                            <span class="tabular text-sm text-muted">{{ (int) round($stage['share']) }} %</span>
                        </dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <div class="mt-6 grid gap-6 lg:grid-cols-5">
            {{-- Nachfassen --}}
            <section aria-labelledby="follow-up-heading" class="panel flex flex-col lg:col-span-3">
                <div class="px-5 pt-5 sm:px-6">
                    <h2 id="follow-up-heading" class="text-base font-semibold text-ink">Nachfassen</h2>
                    <p class="mt-1 text-sm text-muted">Noch keine Rückmeldung seit über {{ $reminderDays }} Tagen.</p>
                </div>

                @if ($awaitingReply->isEmpty())
                    <p class="px-5 py-8 text-sm text-muted sm:px-6">
                        Gerade wartet keine Bewerbung zu lange. Sobald eine Bewerbung {{ $reminderDays }} Tage ohne
                        Antwort bleibt, steht sie hier.
                    </p>
                @else
                    <ul class="mt-3 divide-y divide-line border-t border-line">
                        @foreach ($awaitingReply as $waiting)
                            @php $days = (int) $waiting->application_date->diffInDays(now()); @endphp
                            <li wire:key="waiting-{{ $waiting->id }}">
                                <a href="{{ route('applications.show', $waiting->id) }}" wire:navigate
                                    class="flex items-center gap-4 px-5 py-3.5 transition-colors hover:bg-sunken sm:px-6">
                                    <x-company-mark :name="$waiting->company->name" size="sm" />
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-sm font-medium text-ink">{{ $waiting->company->name }}</span>
                                        <span class="block truncate text-sm text-muted">{{ $waiting->job_title }}</span>
                                    </span>
                                    <span class="shrink-0 text-sm text-muted">seit {{ $days }} Tagen</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <div class="mt-auto flex items-center justify-between gap-4 border-t border-line px-5 py-4 sm:px-6">
                    <p id="reminder-label" class="text-sm text-muted">
                        Zusätzlich einmal per E-Mail erinnern
                    </p>
                    <button type="button" role="switch" wire:click="toggleReminders"
                        aria-checked="{{ auth()->user()->reminder_emails ? 'true' : 'false' }}"
                        aria-labelledby="reminder-label"
                        class="group relative inline-flex h-6 w-11 shrink-0 cursor-pointer items-center rounded-full bg-zinc-300 transition-colors aria-checked:bg-accent dark:bg-zinc-600">
                        <span class="inline-block size-5 translate-x-0.5 rounded-full bg-white shadow transition-transform group-aria-checked:translate-x-5.5"></span>
                    </button>
                </div>
            </section>

            {{-- Bewerbungen pro Monat --}}
            <section aria-labelledby="monthly-heading" class="panel p-5 sm:p-6 lg:col-span-2">
                <h2 id="monthly-heading" class="text-base font-semibold text-ink">Bewerbungen pro Monat</h2>
                <p class="mt-1 text-sm text-muted">Die letzten {{ $monthly->count() }} Monate</p>

                <ol class="mt-6 flex h-44 items-end gap-2 sm:gap-3">
                    @foreach ($monthly as $month)
                        <li wire:key="month-{{ $month['key'] }}" class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                            <span class="tabular text-xs font-medium text-ink" aria-hidden="true">{{ $month['count'] ?: '' }}</span>
                            <span @class([
                                'w-full max-w-10 rounded-t-md',
                                'bg-brand-accent' => $month['count'] > 0,
                                'bg-sunken' => $month['count'] === 0,
                            ]) style="height: {{ $month['count'] > 0 ? max(6, round($month['count'] / $monthlyMax * 100)) : 4 }}%"
                                aria-hidden="true"></span>
                            <span class="text-xs text-muted" aria-hidden="true">{{ $month['short'] }}</span>
                            <span class="sr-only">{{ $month['long'] }}: {{ $month['count'] }} {{ $month['count'] === 1 ? 'Bewerbung' : 'Bewerbungen' }}</span>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-5">
            {{-- Neueste Bewerbungen --}}
            <section aria-labelledby="recent-heading" class="panel lg:col-span-3">
                <div class="flex items-baseline justify-between gap-4 px-5 pt-5 sm:px-6">
                    <h2 id="recent-heading" class="text-base font-semibold text-ink">Neueste Bewerbungen</h2>
                    <a href="{{ route('applications.index') }}" wire:navigate class="link text-sm">Alle Bewerbungen</a>
                </div>

                <ul class="mt-3 divide-y divide-line border-t border-line">
                    @foreach ($recentApplications as $application)
                        <li wire:key="recent-{{ $application->id }}">
                            <a href="{{ route('applications.show', $application->id) }}" wire:navigate
                                class="flex items-center gap-4 px-5 py-3.5 transition-colors hover:bg-sunken sm:px-6">
                                <x-company-mark :name="$application->company->name" size="sm" />
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-medium text-ink">{{ $application->job_title }}</span>
                                    <span class="block truncate text-sm text-muted">{{ $application->company->name }}</span>
                                </span>
                                <span class="hidden text-sm text-muted sm:block">{{ $application->application_date->format('d.m.Y') }}</span>
                                <x-status-pill :status="$application->statusHistories->first()?->status" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>

            {{-- Letzte Änderungen: ein echter zeitlicher Ablauf --}}
            <section aria-labelledby="activity-heading" class="panel p-5 sm:p-6 lg:col-span-2">
                <h2 id="activity-heading" class="text-base font-semibold text-ink">Letzte Änderungen</h2>

                <ol class="mt-5 space-y-5 border-s border-line ps-5">
                    @foreach ($recentActivity as $activity)
                        <li wire:key="activity-{{ $activity->id }}" class="relative" data-status="{{ \App\Enums\ApplicationStatus::toneFor($activity->status) }}">
                            <span class="status-dot absolute top-1.5 -start-[1.5625rem] ring-4 ring-surface" aria-hidden="true"></span>
                            <p class="text-sm text-ink">
                                <span class="font-medium">{{ \App\Enums\ApplicationStatus::labelFor($activity->status) }}</span>
                                bei {{ $activity->application->company->name }}
                            </p>
                            <p class="mt-0.5 truncate text-sm text-muted">
                                {{ $activity->application->job_title }},
                                <time datetime="{{ $activity->changed_at->toDateString() }}">{{ $activity->changed_at->translatedFormat('j. F') }}</time>
                            </p>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>
    @endif

    <flux:modal name="create-application-dashboard" class="w-full md:max-w-2xl">
        <livewire:applications.create />
    </flux:modal>
</x-page>
