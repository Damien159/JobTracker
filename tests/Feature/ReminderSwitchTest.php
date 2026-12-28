<?php

use App\Livewire\Dashboard;
use App\Models\User;
use Livewire\Livewire;

test('reminder emails can be switched on', function () {
    $this->actingAs($user = User::factory()->create());

    Livewire::test(Dashboard::class)->call('toggleReminders');

    expect($user->fresh()->reminder_emails)->toBeTrue();
});
