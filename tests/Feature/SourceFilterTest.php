<?php

use App\Livewire\Applications\Index;
use App\Models\User;
use Livewire\Livewire;

test('the source filter hides other applications', function () {
    $this->actingAs($user = User::factory()->create());
    createApplication($user, ['source' => 'linkedin'], 'Acme');
    createApplication($user, ['source' => 'empfehlung'], 'Zeta');

    Livewire::test(Index::class)->set('sourceFilter', 'empfehlung')->assertSee('Zeta')->assertDontSee('Acme');
});
