<?php

use App\Models\User;

test('an unknown address shows the German 404 page', function () {
    $this->get('/gibt-es-nicht')
        ->assertNotFound()
        ->assertSee('lang="de"', false)
        ->assertSee('<title>Seite nicht gefunden – ', false)
        ->assertSee('Zur Übersicht');
});

test('another account\'s application looks like a missing page', function () {
    $owner = User::factory()->create();
    $application = createApplication($owner);

    $this->actingAs(User::factory()->create())
        ->get(route('applications.show', $application->id))
        ->assertNotFound()
        ->assertSee('Seite nicht gefunden')
        ->assertDontSee($application->job_title);
});

test('every error page renders without the asset build', function (string $code, string $title) {
    $html = view("errors.$code")->render();

    expect($html)
        ->toContain('<html lang="de">')
        ->toContain($title)
        ->toContain('Fehler '.$code)
        ->not->toContain('/build/');
})->with([
    ['401', 'Bitte melde dich an'],
    ['403', 'Kein Zugriff'],
    ['404', 'Seite nicht gefunden'],
    ['419', 'Sitzung abgelaufen'],
    ['429', 'Zu viele Versuche'],
    ['500', 'Etwas ist schiefgelaufen'],
    ['503', 'JobTracker wird gerade aktualisiert'],
]);
