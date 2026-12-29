<?php

use App\Models\User;

test('the command creates a verified demo account', function () {
    $this->artisan('demo:create')->assertSuccessful();

    $user = User::where('email', 'demo@example.com')->sole();

    expect($user->email_verified_at)->not->toBeNull()
        ->and($user->applications()->count())->toBe(8);
});
