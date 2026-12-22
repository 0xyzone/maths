import { defineConfig } from 'vite';
import laravel, { refreshPaths } from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';
import fs from 'node:fs';

const sslKey = '/Applications/MAMP/conf/apache/ssl/maths.key';
const sslCert = '/Applications/MAMP/conf/apache/ssl/maths.crt';
const hasLocalSsl = fs.existsSync(sslKey) && fs.existsSync(sslCert);

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: [
                ...refreshPaths,
                'app/Filament/**',
                'app/Livewire/**',
            ],
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        host: 'maths.local',
        cors: true,
        https: hasLocalSsl
            ? {
                  key: fs.readFileSync(sslKey),
                  cert: fs.readFileSync(sslCert),
              }
            : false,
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
