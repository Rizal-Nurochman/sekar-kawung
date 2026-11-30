import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Inter', {
                    weights: [300, 400, 500, 600, 700, 800],
                }),
                bunny('Plus Jakarta Sans', {
                    weights: [400, 500, 600, 700, 800],
                }),
                // Proxy for FONTSPRING DEMO - Clari (commercial, Figma 349:1091 uses 50/36px Regular 500)
                // Closest free: Instrument Serif (high-contrast serif, open S) + Fraunces as fallback
                bunny('Instrument Serif', {
                    weights: [400],
                }),
                bunny('Fraunces', {
                    weights: [400, 500, 600, 700],
                    styles: ['normal'],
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
