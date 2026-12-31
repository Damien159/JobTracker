<x-error-page code="503" title="JobTracker wird gerade aktualisiert"
    message="In ein paar Minuten ist alles wieder erreichbar.">
    <a class="button" href="{{ url()->current() }}">Erneut versuchen</a>
</x-error-page>
