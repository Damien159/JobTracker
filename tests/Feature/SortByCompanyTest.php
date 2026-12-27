<?php

use App\Livewire\Applications\Index;
use App\Models\User;
use Livewire\Livewire;

test('sorting by company lists all own applications', function () {
    $this->actingAs($user = User::factory()->create());
    createApplication($user, company: 'Zeta');
    createApplication($user, company: 'Acme');

    Livewire::test(Index::class)->set('sortBy', 'company')->assertSeeInOrder(['Acme', 'Zeta']);
});
