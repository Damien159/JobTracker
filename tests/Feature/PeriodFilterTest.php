<?php

use App\Livewire\Applications\Index;
use App\Models\User;
use Livewire\Livewire;

test('the period filter hides older applications', function () {
    $this->actingAs($user = User::factory()->create());
    createApplication($user, ['application_date' => now()->subDays(5)], 'Acme');
    createApplication($user, ['application_date' => now()->subDays(60)], 'Zeta');

    Livewire::test(Index::class)->set('period', '30')->assertSee('Acme')->assertDontSee('Zeta');
});
