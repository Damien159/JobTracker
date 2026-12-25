<?php

use App\Livewire\Applications\Create;
use App\Models\User;
use Livewire\Livewire;

test('values that do not fit into the database are rejected', function (string $field, mixed $value) {
    $this->actingAs(User::factory()->create());

    Livewire::test(Create::class)
        ->set('companyName', 'Acme')
        ->set('jobTitle', 'Developer')
        ->set($field, $value)
        ->call('save')
        ->assertHasErrors($field);
})->with([
    'long url' => ['jobPostingUrl', 'https://example.com/'.str_repeat('a', 300)],
    'huge salary' => ['desiredSalary', 1000000000],
    'long tags' => ['tags', str_repeat('a', 256)],
    'long phone' => ['contactPhone', str_repeat('1', 256)],
]);
