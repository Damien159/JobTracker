<?php

use App\Models\User;

test('the newest entry wins when timestamps are equal', function () {
    $application = createApplication(User::factory()->create());
    $time = now();

    $application->statusHistories()->create(['status' => 'beworben', 'changed_at' => $time]);
    $application->statusHistories()->create(['status' => 'interview', 'changed_at' => $time]);

    expect($application->currentStatus())->toBe('interview');
});
