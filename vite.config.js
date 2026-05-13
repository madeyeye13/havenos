import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            // Livewire v4 needs blade file changes to trigger hot reload
            refresh: [
                'resources/views/**',
                'app/Livewire/**',
                'app/Http/Middleware/**',
            ],
        }),

        // Tailwind v4 plugin — replaces postcss config and tailwind.config.js
        tailwindcss(),
    ],

    // Alias for cleaner imports if needed later (e.g. @/composables/...)
    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },
})