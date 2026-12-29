<?php

use App\Models\ApplicationStatusHistory;

test('a new history entry starts as applied', function () {
    expect(ApplicationStatusHistory::factory()->create()->status)->toBe('beworben');
});
