<?php

use App\Livewire\Applications\Index;
use App\Models\User;
use Livewire\Livewire;

test('an unknown status is not saved', function () {
    $this->actingAs($user = User::factory()->create());
    $application = createApplication($user);

    Livewire::test(Index::class)
        ->call('updateStatus', $application->id, 'quatsch')
        ->assertStatus(422);

    expect($application->statusHistories()->count())->toBe(0);
});
