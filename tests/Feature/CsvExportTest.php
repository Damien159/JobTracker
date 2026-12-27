<?php

use App\Livewire\Applications\Index;
use App\Models\User;
use Livewire\Livewire;

test('the list can be downloaded as csv', function () {
    $this->actingAs($user = User::factory()->create());
    createApplication($user, company: '=Formel');

    Livewire::test(Index::class)->call('export')->assertFileDownloaded('bewerbungen.csv');
});
