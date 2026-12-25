<?php

use App\Livewire\Applications\Create;
use App\Models\User;
use Livewire\Livewire;

test('a company name with an apostrophe does not break the click handler', function () {
    $this->actingAs($user = User::factory()->create());
    createApplication($user, company: "O'Brien");

    Livewire::test(Create::class)
        ->set('companyName', 'Brien')
        ->assertDontSeeHtml("'O&#039;Brien')");
});
