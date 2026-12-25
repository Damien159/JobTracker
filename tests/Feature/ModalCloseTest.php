<?php

use App\Livewire\Applications\Create;
use App\Livewire\Applications\Edit;
use App\Models\User;
use Livewire\Livewire;

test('saving a new application closes the modal', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(Create::class)
        ->set('companyName', 'Acme')
        ->set('jobTitle', 'Developer')
        ->call('save')
        ->assertDispatched('modal-close');
});

test('saving changes closes the modal', function () {
    $this->actingAs($user = User::factory()->create());
    $application = createApplication($user);

    Livewire::test(Edit::class)
        ->call('loadApplication', $application->id)
        ->call('save')
        ->assertDispatched('modal-close');
});
