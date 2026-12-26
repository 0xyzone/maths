import { defineConfig, loadEnv } from 'vite';
import laravel, { refreshPaths } from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';
import fs from 'node:fs';

function resolveLocalSsl(env) {
    const candidates = [
        [env.VITE_SSL_KEY, env.VITE_SSL_CERT],
        ['/Applications/MAMP/conf/apache/ssl/maths.key', '/Applications/MAMP/conf/apache/ssl/maths.crt'],
        ['D:/wamp64/bin/apache/apache2.4.65/conf/ssl/maths.key', 'D:/wamp64/bin/apache/apache2.4.65/conf/ssl/maths.crt'],
    ];

    for (const [keyPath, certPath] of candidates) {
        if (keyPath && certPath && fs.existsSync(keyPath) && fs.existsSync(certPath)) {
            return {
                key: fs.readFileSync(keyPath),
                cert: fs.readFileSync(certPath),
            };
        }
    }

    return false;
}

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd(), '');

    return {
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
            https: resolveLocalSsl(env),
            watch: {
                ignored: ['**/storage/framework/views/**'],
            },
        },
    };
});
