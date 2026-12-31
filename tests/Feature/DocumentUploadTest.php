<?php

use App\Livewire\Applications\DocumentUpload;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    Storage::fake('local');
    $this->actingAs($this->user = User::factory()->create());
    $this->application = createApplication($this->user);
});

test('a wrong file type is reported as soon as it is chosen', function () {
    Livewire::test(DocumentUpload::class, ['application' => $this->application])
        ->set('file', UploadedFile::fake()->create('foto.png', 10, 'image/png'))
        ->assertHasErrors(['file' => 'mimes']);
});

test('a chosen file shows its name before uploading and is stored privately', function () {
    $component = Livewire::test(DocumentUpload::class, ['application' => $this->application])
        ->set('file', UploadedFile::fake()->create('Lebenslauf.pdf', 20, 'application/pdf'))
        ->assertHasNoErrors()
        ->assertSee('Lebenslauf.pdf')
        ->call('saveDocument')
        ->assertDispatched('document-uploaded')
        ->assertSee('Datei auswählen');

    $document = $this->application->documents()->sole();
    expect($document->original_filename)->toBe('Lebenslauf.pdf');
    Storage::disk('local')->assertExists($document->path);

    $component->call('delete', $document->id);
    Storage::disk('local')->assertMissing($document->path);
    expect($this->application->documents()->count())->toBe(0);
});
