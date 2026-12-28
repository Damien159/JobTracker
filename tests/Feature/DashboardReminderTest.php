<?php

use App\Livewire\Dashboard;
use App\Models\User;
use Livewire\Livewire;

test('the dashboard lists applications without a reply', function () {
    $this->actingAs($user = User::factory()->create());
    createApplication($user, ['application_date' => now()->subDays(10)]);

    Livewire::test(Dashboard::class)->assertSee('Noch keine Rückmeldung');
});
