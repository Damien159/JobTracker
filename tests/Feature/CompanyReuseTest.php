<?php

use App\Livewire\Applications\Create;
use App\Models\Company;
use App\Models\User;
use Livewire\Livewire;

test('typing the name of a known company does not create a duplicate', function () {
    $this->actingAs($user = User::factory()->create());
    createApplication($user, company: 'Acme');

    Livewire::test(Create::class)
        ->set('companyName', 'Acme')
        ->set('jobTitle', 'Developer')
        ->call('save');

    expect(Company::count())->toBe(1);
});
