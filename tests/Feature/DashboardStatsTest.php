<?php

use App\Livewire\Dashboard;
use App\Models\User;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

beforeEach(function () {
    Carbon::setTestNow('2026-12-15 10:00:00');
    $this->actingAs($this->user = User::factory()->create());
});

afterEach(fn () => Carbon::setTestNow());

test('the monthly history shows the last six months, including empty ones', function () {
    createApplication($this->user, ['application_date' => '2026-12-01']);
    createApplication($this->user, ['application_date' => '2026-12-10']);
    createApplication($this->user, ['application_date' => '2026-09-03']);
    createApplication($this->user, ['application_date' => '2026-01-20']); // zu alt

    Livewire::test(Dashboard::class)->assertViewHas('monthly', function ($monthly) {
        return $monthly->pluck('count', 'key')->all() === [
            '2026-07' => 0,
            '2026-08' => 0,
            '2026-09' => 1,
            '2026-10' => 0,
            '2026-11' => 0,
            '2026-12' => 2,
        ] && $monthly->last()['long'] === 'Dezember 2026';
    });
});

test('the pipeline counts every application at its current station', function () {
    createApplication($this->user)->statusHistories()->create(['status' => 'beworben', 'changed_at' => now()]);
    $interview = createApplication($this->user, company: 'Zweite');
    $interview->statusHistories()->create(['status' => 'beworben', 'changed_at' => now()->subDay()]);
    $interview->statusHistories()->create(['status' => 'interview', 'changed_at' => now()]);

    Livewire::test(Dashboard::class)
        ->assertViewHas('interviewRate', 50)
        ->assertViewHas('pipeline', fn ($pipeline) => $pipeline->pluck('count', 'status')->all() === [
            'beworben' => 1,
            'interview' => 1,
            'zusage' => 0,
            'absage' => 0,
        ]);
});

test('a first visit invites to create or import an application', function () {
    Livewire::test(Dashboard::class)
        ->assertSee('Leg deine erste Bewerbung an')
        ->assertSee('Ordner importieren');
});

test('the dashboard no longer loads a chart library from a CDN', function () {
    $this->get(route('dashboard'))->assertDontSee('cdn.jsdelivr.net', false);
});
