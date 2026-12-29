<?php

use App\Models\Application;

test('the factory can set a status', function () {
    expect(Application::factory()->withStatus('interview')->create()->currentStatus())->toBe('interview');
});
