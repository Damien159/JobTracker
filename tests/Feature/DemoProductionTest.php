<?php

use App\Models\User;

test('production is protected', function () {
    app()->detectEnvironment(fn () => 'production');

    $this->artisan('demo:create')->assertFailed();

    expect(User::count())->toBe(0);
});
