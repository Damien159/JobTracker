<?php

use App\Models\User;

beforeEach(function () {
    $this->actingAs($this->user = User::factory()->create());
});

test('pages name themselves in the title', function (string $route, string $title) {
    $this->get(route($route))
        ->assertOk()
        ->assertSee('<title>'.$title.' – ', false);
})->with([
    ['dashboard', 'Übersicht'],
    ['applications.index', 'Bewerbungen'],
    ['applications.import', 'Ordner importieren'],
]);

test('the detail page names the position and the company', function () {
    $application = createApplication($this->user, ['job_title' => 'Backend Developer'], company: 'Acme');

    $this->get(route('applications.show', $application->id))
        ->assertSee('<title>Backend Developer bei Acme – ', false);
});

test('the layout offers a skip link, a main landmark and a description', function () {
    $this->get(route('dashboard'))
        ->assertSee('href="#main"', false)
        ->assertSee('<main id="main"', false)
        ->assertSee('<meta name="description"', false)
        ->assertSee('lang="de"', false);
});
