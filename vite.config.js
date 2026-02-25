import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],

<<<<<<< Updated upstream
    // server: {
    //     host: '0.0.0.0', // Listen on all network interfaces
    //     hmr: {
    //         host: '192.168.1.12', // YOUR IP FROM STEP 1
    //     },
    // },
=======
    server: {
        host: '0.0.0.0', // Listen on all network interfaces
        hmr: {
            host: '192.168.1.11', // YOUR IP FROM STEP 1
        },
    },

>>>>>>> Stashed changes

});



