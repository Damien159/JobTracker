<x-error-page code="419" title="Sitzung abgelaufen"
    message="Aus Sicherheitsgründen läuft ein geöffnetes Formular nach einer Weile ab. Geh zurück, lade die Seite neu und sende es noch einmal.">
    <a class="button" href="{{ url()->previous() }}">Zurück zur vorigen Seite</a>
    <a class="link" href="{{ route('dashboard') }}">Zur Übersicht</a>
</x-error-page>
