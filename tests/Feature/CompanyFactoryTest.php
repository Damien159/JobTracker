<?php

use App\Models\Company;

test('a company gets an owner', function () {
    expect(Company::factory()->create()->user_id)->not->toBeNull();
});
