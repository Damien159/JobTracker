<?php

use App\Models\User;
use Illuminate\Support\Facades\Storage;

test('deleting an application removes its files', function () {
    Storage::fake('local');
    $application = createApplication(User::factory()->create());
    $path = "application-documents/{$application->id}/cv.pdf";
    Storage::disk('local')->put($path, 'x');

    $application->delete();

    Storage::disk('local')->assertMissing($path);
});
