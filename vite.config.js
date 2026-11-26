import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
<<<<<<< HEAD
<<<<<<< HEAD
=======
import tailwindcss from '@tailwindcss/vite';
>>>>>>> origin/andhika
=======
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';
>>>>>>> origin/irsyad

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
<<<<<<< HEAD
        }),
<<<<<<< HEAD
    ],
=======
=======
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
>>>>>>> origin/irsyad
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
<<<<<<< HEAD
>>>>>>> origin/andhika
=======
>>>>>>> origin/irsyad
});
