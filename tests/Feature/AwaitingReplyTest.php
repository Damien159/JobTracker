<?php

use App\Models\Application;
use App\Models\User;

test('only old applications without a reply are found', function () {
    $user = User::factory()->create();
    $old = createApplication($user, ['application_date' => now()->subDays(6)]);
    createApplication($user, ['application_date' => now()->subDay()]);
    $answered = createApplication($user, ['application_date' => now()->subDays(6)]);
    $answered->statusHistories()->create(['status' => 'absage', 'changed_at' => now()]);

    expect(Application::awaitingReply()->pluck('id')->all())->toBe([$old->id]);
});
