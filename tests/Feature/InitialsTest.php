<?php

use App\Livewire\Applications\Index;
use App\Models\User;
use Livewire\Livewire;

test('a company starting with an umlaut gets a readable initial', function () {
    $this->actingAs($user = User::factory()->create());
    createApplication($user, company: 'österreichische Post');

    Livewire::test(Index::class)->assertSee('Ö');
});
