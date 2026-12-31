<x-error-page code="429" title="Zu viele Versuche"
    message="Es kamen in kurzer Zeit zu viele Anfragen. Warte eine Minute und versuche es dann erneut.">
    <a class="button" href="{{ url()->current() }}">Erneut versuchen</a>
</x-error-page>
