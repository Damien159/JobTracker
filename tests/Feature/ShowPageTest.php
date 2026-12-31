<?php

use App\Livewire\Applications\Show;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs($this->user = User::factory()->create());
    $this->application = createApplication($this->user, ['job_posting_url' => 'https://example.com/job']);
    $this->application->statusHistories()->create(['status' => 'beworben', 'changed_at' => now()->subDay()]);
});

test('the status can be changed on the detail page', function () {
    Livewire::test(Show::class, ['applicationId' => $this->application->id])
        ->call('updateStatus', 'interview')
        ->assertDispatched('toast-show')
        ->assertSee('Interview');

    expect($this->application->currentStatus())->toBe('interview');
});

test('choosing the current status again adds no history entry', function () {
    Livewire::test(Show::class, ['applicationId' => $this->application->id])->call('updateStatus', 'beworben');

    expect($this->application->statusHistories()->count())->toBe(1);
});

test('an unknown status is rejected on the detail page', function () {
    Livewire::test(Show::class, ['applicationId' => $this->application->id])
        ->call('updateStatus', 'quatsch')
        ->assertStatus(422);
});

test('the detail page of another user is not found', function () {
    $foreign = createApplication(User::factory()->create());

    $this->get(route('applications.show', $foreign->id))->assertNotFound();
});

test('the detail page shows no placeholder tabs and opens the posting safely', function () {
    $this->get(route('applications.show', $this->application->id))
        ->assertOk()
        ->assertDontSee('bald verfügbar')
        ->assertSee('rel="noopener noreferrer"', false)
        ->assertSee('role="tablist"', false);
});
