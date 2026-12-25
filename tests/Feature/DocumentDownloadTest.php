<?php

use App\Models\User;
use Illuminate\Support\Facades\Storage;

test('a missing file results in a 404', function () {
    Storage::fake('local');
    $this->actingAs($user = User::factory()->create());

    $document = createApplication($user)->documents()->create([
        'type' => 'lebenslauf',
        'original_filename' => 'cv.pdf',
        'path' => 'application-documents/fehlt.pdf',
        'mime_type' => 'application/pdf',
        'size' => 1,
        'uploaded_at' => now(),
    ]);

    $this->get(route('documents.download', $document))->assertNotFound();
});
