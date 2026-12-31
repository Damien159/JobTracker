<x-error-page code="403" title="Kein Zugriff"
    message="Diese Seite gehört zu einem anderen Konto oder ist für dich nicht freigegeben.">
    <a class="button" href="{{ route('dashboard') }}">Zur Übersicht</a>
</x-error-page>
