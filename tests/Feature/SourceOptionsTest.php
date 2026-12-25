<?php

use App\Livewire\Applications\Create;
use App\Livewire\Applications\Edit;
use App\Models\User;
use Livewire\Livewire;

test('the forms only offer sources the database accepts', function (string $component) {
    $this->actingAs(User::factory()->create());

    Livewire::test($component)->assertDontSee('sozialmedia');
})->with([Create::class, Edit::class]);
