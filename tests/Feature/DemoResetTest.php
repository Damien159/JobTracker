<?php

use App\Models\Application;
use App\Models\Company;
use App\Models\Contact;

test('running the command twice does not duplicate data', function () {
    $this->artisan('demo:create');
    $this->artisan('demo:create');

    expect(Application::count())->toBe(8)
        ->and(Company::count())->toBe(8)
        ->and(Contact::count())->toBe(8);
});
