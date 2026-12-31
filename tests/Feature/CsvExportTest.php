<?php

use App\Livewire\Applications\Index;
use App\Models\User;
use Livewire\Livewire;

test('the list can be downloaded as csv', function () {
    $this->actingAs($user = User::factory()->create());
    createApplication($user, company: '=Formel');

    Livewire::test(Index::class)->call('export')->assertFileDownloaded('bewerbungen.csv');
});

test('the csv uses readable labels and defuses formulas', function () {
    $this->actingAs($user = User::factory()->create());
    createApplication($user, ['source' => 'linkedin'], company: '=Formel')
        ->statusHistories()->create(['status' => 'interview', 'changed_at' => now()]);

    $csv = "\xEF\xBB\xBF"
        ."Firma;Position;Status;\"Beworben am\";Quelle;Kontakt;Tags\n"
        ."'=Formel;Entwickler;Interview;01.09.2026;LinkedIn;;\n";

    Livewire::test(Index::class)->call('export')->assertFileDownloaded('bewerbungen.csv', $csv);
});
