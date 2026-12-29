<?php

use App\Models\User;
use Database\Seeders\DemoDataSeeder;

test('the demo data belongs to the given user', function () {
    $user = User::factory()->create();

    (new DemoDataSeeder)->seedFor($user);

    expect($user->applications()->count())->toBe(8);
});
