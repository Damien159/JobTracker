<?php

use App\Livewire\Applications\Create;
use App\Livewire\Applications\Index;
use App\Livewire\Applications\Show;
use App\Livewire\Dashboard;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs($this->user = User::factory()->create());
});

test('changing the status confirms the new status', function () {
    $application = createApplication($this->user);

    Livewire::test(Index::class)
        ->call('updateStatus', $application->id, 'interview')
        ->assertDispatched('toast-show', slots: ['text' => 'Status auf „Interview“ gesetzt.'], dataset: ['variant' => 'success'], duration: 5000);
});

test('saving a new application confirms it', function () {
    Livewire::test(Create::class)
        ->set('companyName', 'Acme')
        ->set('jobTitle', 'Developer')
        ->call('save')
        ->assertDispatched('toast-show');
});

test('deleting an application is confirmed on the list it returns to', function () {
    $application = createApplication($this->user);

    Livewire::test(Show::class, ['applicationId' => $application->id])
        ->call('delete')
        ->assertRedirect(route('applications.index'));

    expect(session('toast'))->toBe('Bewerbung gelöscht.');

    Livewire::test(Index::class)->assertDispatched('toast-show', slots: ['text' => 'Bewerbung gelöscht.'], dataset: ['variant' => 'success'], duration: 5000);
});

test('switching reminders confirms the new setting', function () {
    Livewire::test(Dashboard::class)
        ->call('toggleReminders')
        ->assertDispatched('toast-show', slots: ['text' => 'E-Mail-Erinnerungen eingeschaltet.'], dataset: ['variant' => 'success'], duration: 5000);
});

test('the list loads contacts without one query per application', function () {
    $count = function () {
        DB::flushQueryLog();
        DB::enableQueryLog();
        Livewire::test(Index::class);

        return count(DB::getQueryLog());
    };

    $addApplication = function () {
        $application = createApplication($this->user, company: fake()->unique()->company());
        $contact = Contact::create(['user_id' => $this->user->id, 'company_id' => $application->company_id, 'name' => fake()->name()]);
        $application->update(['contact_id' => $contact->id]);
    };

    $addApplication();
    $few = $count();

    foreach (range(1, 5) as $i) {
        $addApplication();
    }

    expect($count())->toBe($few);
});
