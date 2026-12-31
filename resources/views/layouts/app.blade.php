<x-layouts::app.sidebar :title="$title ?? null">
    <flux:main class="!p-0">
        <main id="main" tabindex="-1" class="px-4 pt-6 pb-16 sm:px-6 lg:px-10 lg:pt-10 focus:outline-none">
            {{ $slot }}
        </main>
    </flux:main>
</x-layouts::app.sidebar>
