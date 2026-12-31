<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-page antialiased">
    <div class="grid min-h-dvh lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">
        {{-- Markenfläche: zeigt, was JobTracker tut, an einem Beispielverlauf --}}
        <aside class="relative hidden flex-col justify-between overflow-hidden bg-zinc-950 p-10 text-zinc-100 lg:flex xl:p-14"
            aria-label="Über JobTracker">
            <x-app-logo href="{{ route('home') }}" class="[&_.text-ink]:text-white" />

            <div class="max-w-md">
                <p class="text-3xl leading-tight font-semibold tracking-tight text-balance text-white xl:text-4xl">
                    Wissen, wo jede Bewerbung steht.
                </p>
                <p class="mt-4 text-base text-zinc-300">
                    Status, Ansprechpersonen und Unterlagen an einem Ort. JobTracker erinnert dich, wenn eine Antwort ausbleibt.
                </p>

                <figure class="mt-10 rounded-xl border border-white/10 bg-white/[0.04] p-6">
                    <figcaption class="flex items-baseline justify-between gap-4">
                        <span class="font-medium text-white">Junior Web Developer</span>
                        <span class="text-sm text-zinc-400">Alpenbyte GmbH</span>
                    </figcaption>
                    <ol class="mt-5 space-y-4 border-s border-white/15 ps-5 text-sm">
                        <li class="relative" data-status="beworben">
                            <span class="status-dot absolute top-1.5 -start-[1.5625rem] ring-4 ring-zinc-950" aria-hidden="true"></span>
                            <span class="text-white">Beworben</span> <span class="text-zinc-400">am 2. Dezember</span>
                        </li>
                        <li class="relative" data-status="interview">
                            <span class="status-dot absolute top-1.5 -start-[1.5625rem] ring-4 ring-zinc-950" aria-hidden="true"></span>
                            <span class="text-white">Interview</span> <span class="text-zinc-400">am 9. Dezember</span>
                        </li>
                        <li class="relative" data-status="zusage">
                            <span class="status-dot absolute top-1.5 -start-[1.5625rem] ring-4 ring-zinc-950" aria-hidden="true"></span>
                            <span class="text-white">Zusage</span> <span class="text-zinc-400">am 16. Dezember</span>
                        </li>
                    </ol>
                </figure>
            </div>

            <ul class="grid gap-2 text-sm text-zinc-300">
                <li>Bewerbungen anlegen oder ganze Bewerbungsordner importieren</li>
                <li>Nachfassen, wenn nach {{ config('reminders.after_days') }} Tagen keine Antwort kam</li>
                <li>Daten bleiben in deinem Konto, Unterlagen werden privat gespeichert</li>
            </ul>
        </aside>

        <main id="main" class="flex flex-col px-6 py-10 sm:px-10">
            <div class="lg:hidden">
                <x-app-logo href="{{ route('home') }}" />
            </div>

            <div class="mx-auto flex w-full max-w-sm flex-1 flex-col justify-center py-10">
                {{ $slot }}
            </div>
        </main>
    </div>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
</body>

</html>
