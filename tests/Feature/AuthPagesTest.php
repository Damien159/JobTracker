<?php

test('auth pages are German, have a main landmark and name themselves', function (string $route, string $title, string $heading) {
    $this->get(route($route))
        ->assertOk()
        ->assertSee('lang="de"', false)
        ->assertSee('<main id="main"', false)
        ->assertSee('<title>'.$title.' – ', false)
        ->assertSee($heading);
})->with([
    ['login', 'Anmelden', 'Willkommen zurück'],
    ['register', 'Registrieren', 'Konto erstellen'],
    ['password.request', 'Passwort vergessen', 'Passwort vergessen'],
]);

test('the login page offers no sign-in method that does not exist', function () {
    $this->get(route('login'))
        ->assertDontSee('Google')
        ->assertDontSee('pexels', false);
});

test('a sent reset link is announced to screen readers', function () {
    $this->withSession(['status' => 'Wir haben dir einen Link geschickt.'])
        ->get(route('password.request'))
        ->assertSee('role="status"', false)
        ->assertSee('Wir haben dir einen Link geschickt.');
});
