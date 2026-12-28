import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig(({ mode }) => {
    const emitSourcemaps = mode === 'development';
    const configuredPublicUrl = process.env.FIGMA_PUBLIC_URL?.replace(/\/+$/, '');
    const devServerHost = process.env.FIGMA_DEV_SERVER_HOST || '0.0.0.0';
    const devServerPort = Number.parseInt(process.env.PORT || '8443', 10);

    return {
        base: configuredPublicUrl ? `${configuredPublicUrl}/` : '/',
        build: {
            sourcemap: emitSourcemaps ? 'inline' : false,
            minify: !emitSourcemaps,
        },
        plugins: [
            laravel({
                input: ['resources/css/app.css', 'resources/js/app.js'],
                refresh: true,
            }),
        ],
        server: {
            host: devServerHost,
            port: devServerPort,
            strictPort: true,
        },
        preview: {
            host: devServerHost,
            port: devServerPort,
        },
    };
});
