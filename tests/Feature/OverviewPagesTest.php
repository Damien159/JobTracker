<?php

use App\Livewire\Companies\Index as Companies;
use App\Livewire\Contacts\Index as Contacts;
use App\Livewire\Documents\Index as Documents;
use App\Models\Company;
use App\Models\Contact;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs($this->user = User::factory()->create());

    $application = createApplication($this->user, ['job_title' => 'Entwickler'], company: 'Eigene GmbH');
    Contact::create(['user_id' => $this->user->id, 'company_id' => $application->company_id, 'name' => 'Eva Eigen', 'email' => 'eva@eigen.at']);
    $application->documents()->create([
        'type' => 'lebenslauf', 'original_filename' => 'eigener-lebenslauf.pdf', 'path' => 'x.pdf',
        'mime_type' => 'application/pdf', 'size' => 1200, 'uploaded_at' => now(),
    ]);

    // Daten eines anderen Kontos
    $other = User::factory()->create();
    $foreign = createApplication($other, company: 'Fremde AG');
    Contact::create(['user_id' => $other->id, 'company_id' => $foreign->company_id, 'name' => 'Fritz Fremd']);
    $foreign->documents()->create([
        'type' => 'anschreiben', 'original_filename' => 'fremdes-anschreiben.pdf', 'path' => 'y.pdf',
        'mime_type' => 'application/pdf', 'size' => 1200, 'uploaded_at' => now(),
    ]);
});

test('the overview pages are reachable from the navigation', function (string $route, string $title) {
    $this->get(route($route))
        ->assertOk()
        ->assertSee('<title>'.$title.' – ', false);

    $this->get(route('dashboard'))->assertSee(route($route), false);
})->with([
    ['companies.index', 'Unternehmen'],
    ['contacts.index', 'Kontakte'],
    ['documents.index', 'Unterlagen'],
]);

test('only own records are listed', function (string $component, string $own, string $foreign) {
    Livewire::test($component)->assertSee($own)->assertDontSee($foreign);
})->with([
    [Companies::class, 'Eigene GmbH', 'Fremde AG'],
    [Contacts::class, 'Eva Eigen', 'Fritz Fremd'],
    [Documents::class, 'eigener-lebenslauf.pdf', 'fremdes-anschreiben.pdf'],
]);

test('the overview pages can be searched', function (string $component, string $term, string $hit, string $miss) {
    $second = createApplication($this->user, company: 'Zweite Firma');
    Contact::create(['user_id' => $this->user->id, 'company_id' => $second->company_id, 'name' => 'Zoe Zweit']);
    $second->documents()->create([
        'type' => 'anschreiben', 'original_filename' => 'motivation.pdf', 'path' => 'z.pdf',
        'mime_type' => 'application/pdf', 'size' => 1200, 'uploaded_at' => now(),
    ]);

    Livewire::test($component)->set('search', $term)->assertSee($hit)->assertDontSee($miss);
})->with([
    [Companies::class, 'Zweite', 'Zweite Firma', 'Eigene GmbH'],
    [Contacts::class, 'eigen.at', 'Eva Eigen', 'Zoe Zweit'],
    [Documents::class, 'motivation', 'motivation.pdf', 'eigener-lebenslauf.pdf'],
]);

test('documents can be filtered by type', function () {
    Livewire::test(Documents::class)
        ->set('type', 'anschreiben')
        ->assertDontSee('eigener-lebenslauf.pdf')
        ->assertSee('Keine Datei passt zu diesen Filtern.');
});

test('a new account sees what to do on each overview page', function (string $component, string $text) {
    $this->actingAs(User::factory()->create());

    Livewire::test($component)->assertSee($text);
})->with([
    [Companies::class, 'Noch keine Unternehmen'],
    [Contacts::class, 'Noch keine Kontakte'],
    [Documents::class, 'Noch keine Unterlagen'],
]);

test('a company website without scheme becomes a valid link', function () {
    Company::ownedBy($this->user->id)->first()->update(['website' => 'eigene.at']);

    Livewire::test(Companies::class)->assertSeeHtml('href="https://eigene.at"');
});
