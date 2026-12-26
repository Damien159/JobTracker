<?php

use App\Services\DocumentTextExtractor;

test('it reads the paragraphs of a word file', function () {
    $path = tempnam(sys_get_temp_dir(), 'docx');
    $zip = new ZipArchive;
    $zip->open($path, ZipArchive::OVERWRITE);
    $zip->addFromString('word/document.xml', '<w:document><w:p><w:t>Erste Zeile</w:t></w:p><w:p><w:t>M&amp;M</w:t></w:p></w:document>');
    $zip->close();

    expect(trim((new DocumentTextExtractor)->extract($path, 'docx')))->toBe("Erste Zeile\nM&M");

    unlink($path);
});

test('a broken file results in empty text', function () {
    $path = tempnam(sys_get_temp_dir(), 'pdf');
    file_put_contents($path, 'kein PDF');

    expect((new DocumentTextExtractor)->extract($path, 'pdf'))->toBe('');

    unlink($path);
});
