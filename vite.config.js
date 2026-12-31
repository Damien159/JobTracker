import tailwindcss from '@tailwindcss/vite';
import laravel from 'laravel-vite-plugin';
import { google } from 'laravel-vite-plugin/fonts';
import { defineConfig, lazyPlugins } from 'vite-plus';

export default defineConfig({
    plugins: lazyPlugins(() => [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/passkeys.js',
            ],
            refresh: true,
            fonts: [
                // Die Schriftdateien werden beim Build geladen und selbst ausgeliefert;
                // der Browser fragt keinen Google-Server an. Google liefert nur WOFF2,
                // Bunny zusätzlich WOFF als eigene @font-face-Regeln, die der Browser
                // dann statt der vorgeladenen WOFF2-Dateien nachlädt.
                google('Schibsted Grotesk', {
                    weights: [400, 500, 600, 700],
                    variable: '--font-brand',
                    // Nur die Schnitte vorladen, die über der Falz sichtbar sind
                    preload: [{ weight: 400 }, { weight: 600 }],
                }),
            ],
        }),
        tailwindcss(),
    ]),
    server: {
        cors: true,
        watch: {
            ignored: [
                '**/.agents/**',
                '**/.claude/**',
                '**/.cursor/**',
                '**/.junie/**',
                '**/storage/framework/views/**',
                '**/vendor/**',
            ],
        },
    },
});
