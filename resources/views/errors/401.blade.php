<x-error-page code="401" title="Bitte melde dich an"
    message="Diese Seite ist nur mit einem Konto erreichbar.">
    <a class="button" href="{{ route('login') }}">Anmelden</a>
</x-error-page>
