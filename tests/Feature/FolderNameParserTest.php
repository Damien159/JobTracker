<?php

use App\Services\FolderNameParser;

test('it reads company, date and status', function (string $folder, string $company, ?string $date, string $status) {
    expect((new FolderNameParser)->parse($folder))->toBe(compact('company', 'date', 'status'));
})->with([
    ['Acme GmbH 01.09.2026 Absage', 'Acme GmbH', '2026-09-01', 'absage'],
    ['Acme_2026-09-01_beworben', 'Acme', '2026-09-01', 'beworben'],
    ['Muster-Werke - 3.9.26 - Interview', 'Muster-Werke', '2026-09-03', 'interview'],
    ['Zusage, Beispiel AG (15-10-2026)', 'Beispiel AG', '2026-10-15', 'zusage'],
    ['Nur Firma', 'Nur Firma', null, 'beworben'],
]);
