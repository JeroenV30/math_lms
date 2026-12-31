import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: ['resources/views/**', 'content/**', 'routes/**'],
            fonts: [
                // Interface
                bunny('Atkinson Hyperlegible Next', {
                    alias: 'atkinson',
                    variable: '--font-atkinson',
                    weights: [400, 600],
                    preload: false,
                }),
                bunny('Besley', {
                    alias: 'besley',
                    variable: '--font-besley',
                    weights: [600],
                    preload: false,
                }),
                // Leestekst: rustige boektypografie
                bunny('Source Serif 4', {
                    alias: 'source-serif',
                    variable: '--font-source-serif',
                    weights: [400, 600],
                    styles: ['normal', 'italic'],
                    preload: false,
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
