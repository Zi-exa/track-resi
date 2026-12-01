import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/css/rt-redesign.css', 'resources/js/app.js'],
            refresh: true,
            // UI font is Allo, self-hosted from public/fonts/allo (see
            // resources/views/components/allo-fonts.blade.php) — no webfont
            // registry is registered with Vite anymore.
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
