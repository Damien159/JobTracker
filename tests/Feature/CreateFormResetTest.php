<?php

use App\Livewire\Applications\Create;
use App\Models\User;
use Livewire\Livewire;

test('the date is filled in again after saving', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(Create::class)
        ->set('companyName', 'Acme')
        ->set('jobTitle', 'Developer')
        ->call('save')
        ->assertSet('applicationDate', now()->format('Y-m-d'));
});
