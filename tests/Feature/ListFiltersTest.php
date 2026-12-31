<?php

use App\Livewire\Applications\Index;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs($this->user = User::factory()->create());
});

test('filters can be reset in one step', function () {
    createApplication($this->user, ['source' => 'linkedin'], company: 'Acme');

    Livewire::test(Index::class)
        ->set('search', 'nichts')
        ->set('sourceFilter', 'empfehlung')
        ->assertSee('Keine Bewerbung passt zu diesen Filtern.')
        ->call('resetFilters')
        ->assertSet('search', '')
        ->assertSet('sourceFilter', '')
        ->assertSee('Acme');
});

test('filters are kept in the url', function () {
    createApplication($this->user, company: 'Acme');

    Livewire::withQueryParams(['q' => 'Acme', 'quelle' => 'linkedin'])
        ->test(Index::class)
        ->assertSet('search', 'Acme')
        ->assertSet('sourceFilter', 'linkedin');
});

test('a new account is invited instead of shown an empty table', function () {
    Livewire::test(Index::class)
        ->assertSee('Noch keine Bewerbungen')
        ->assertDontSee('CSV exportieren');
});

test('every status select has an accessible name', function () {
    createApplication($this->user, ['job_title' => 'Tester'], company: 'Acme');

    Livewire::test(Index::class)->assertSeeHtml('aria-label="Status von Tester bei Acme"');
});
