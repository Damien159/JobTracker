<?php

use App\Livewire\Dashboard;
use App\Models\User;
use Livewire\Livewire;

test('the dashboard updates its total when an application is created', function () {
    $this->actingAs($user = User::factory()->create());

    $dashboard = Livewire::test(Dashboard::class)->assertViewHas('total', 0);

    createApplication($user);

    $dashboard->dispatch('application-created')->assertViewHas('total', 1);
});
