<?php

use App\Models\Application;

test('an application has the same owner as its company', function () {
    $application = Application::factory()->create();

    expect($application->user_id)->toBe($application->company->user_id);
});
