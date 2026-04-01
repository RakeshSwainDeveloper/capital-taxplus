import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/user/about.css',
                'resources/css/user/blog.css',
                'resources/css/user/contact.css',
                'resources/css/user/faq.css',
                'resources/css/user/itr-filing.css',
                'resources/css/user/pricing.css',
                'resources/css/user/service.css'
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
