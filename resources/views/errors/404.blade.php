<x-error-page code="404" title="Seite nicht gefunden"
    message="Die Adresse stimmt nicht, oder die Bewerbung wurde inzwischen gelöscht.">
    <a class="button" href="{{ route('dashboard') }}">Zur Übersicht</a>
    <a class="link" href="{{ route('applications.index') }}">Alle Bewerbungen</a>
</x-error-page>
