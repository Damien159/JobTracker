<?php

use App\Services\CoverLetterParser;

test('it finds job title and contact and skips the own data', function () {
    $cv = "max@example.com\n+43 660 1111111";
    $letter = "max@example.com\n0660 1111111\njobs@acme.at\n+43 1 2345678\n\nBewerbung als Junior Developer (m/w/d)\n\nSehr geehrte Frau Mag. Muster,\n\nich bewerbe mich.";

    expect((new CoverLetterParser)->parse($letter, $cv))->toBe([
        'jobTitle' => 'Junior Developer (m/w/d)',
        'contactName' => 'Mag. Muster',
        'contactEmail' => 'jobs@acme.at',
        'contactPhone' => '+43 1 2345678',
    ]);
});

test('a general salutation gives no contact', function () {
    expect((new CoverLetterParser)->parse('Sehr geehrte Damen und Herren,')['contactName'])->toBe('');
});
