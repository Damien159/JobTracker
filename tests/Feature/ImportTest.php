<?php

use App\Livewire\Applications\Import;
use App\Models\Application;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    Storage::fake('local');
    $this->actingAs(User::factory()->create());
});

function importFolder()
{
    return Livewire::test(Import::class)
        ->set('folderName', 'Acme 01.09.2026 Absage')
        ->set('files', [
            UploadedFile::fake()->create('CV_Max.pdf', 10, 'application/pdf'),
            UploadedFile::fake()->create('LAP_Zeugnis.pdf', 10, 'application/pdf'),
        ])
        ->call('analyze');
}

test('the form is filled from the folder', function () {
    importFolder()
        ->assertSet('companyName', 'Acme')
        ->assertSet('applicationDate', '2026-09-01')
        ->assertSet('status', 'absage')
        ->assertSet('types', ['lebenslauf', 'sonstiges']);
});

test('saving creates the application with its documents', function () {
    importFolder()->set('jobTitle', 'Developer')->call('save')->assertHasNoErrors();

    $application = Application::sole();

    expect($application->currentStatus())->toBe('absage')
        ->and($application->documents)->toHaveCount(2);

    Storage::disk('local')->assertExists($application->documents->first()->path);
});

test('the same folder cannot be imported twice', function () {
    importFolder()->set('jobTitle', 'Developer')->call('save');
    importFolder()->set('jobTitle', 'Developer')->call('save')->assertHasErrors('companyName');

    expect(Application::count())->toBe(1);
});
