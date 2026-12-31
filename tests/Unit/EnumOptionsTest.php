<?php

use App\Enums\ApplicationSource;
use App\Enums\ApplicationStatus;
use App\Enums\ApplicationType;
use App\Enums\DocumentType;

test('the enums use the values the database columns accept', function () {
    expect(ApplicationStatus::values())->toBe(['beworben', 'interview', 'zusage', 'absage'])
        ->and(ApplicationSource::values())->toBe(['linkedin', 'firmenwebsite', 'karriereportal', 'empfehlung', 'sonstiges'])
        ->and(ApplicationType::values())->toBe(['ausschreibung', 'initiativ'])
        ->and(DocumentType::values())->toBe(['lebenslauf', 'anschreiben', 'sonstiges']);
});

test('labels and validation rules are derived from the cases', function () {
    expect(ApplicationStatus::labelFor('zusage'))->toBe('Zusage')
        ->and(ApplicationSource::labelFor('linkedin'))->toBe('LinkedIn')
        ->and(ApplicationStatus::labelFor('unbekannt'))->toBe('Unbekannt')
        ->and(ApplicationStatus::rule())->toBe('in:beworben,interview,zusage,absage')
        ->and(ApplicationStatus::toneFor(null))->toBe('beworben')
        ->and(DocumentType::options())->toBe(['lebenslauf' => 'Lebenslauf', 'anschreiben' => 'Anschreiben', 'sonstiges' => 'Sonstiges']);
});
