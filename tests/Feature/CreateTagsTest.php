<?php

use App\Livewire\Applications\Create;
use App\Models\Application;
use App\Models\Company;
use App\Models\Contact;
use App\Models\User;
use Livewire\Livewire;

test('tags are stored when an application is created', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(Create::class)
        ->set('companyName', 'Acme')
        ->set('jobTitle', 'Developer')
        ->set('tags', 'PHP, Remote')
        ->call('save')
        ->assertHasNoErrors();

    expect(Application::sole()->tags)->toBe('PHP, Remote');
});
