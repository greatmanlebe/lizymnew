import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import vue from '@vitejs/plugin-vue'
import tailwindcss from '@tailwindcss/vite'
import { wayfinder } from '@laravel/vite-plugin-wayfinder'
import { VitePWA } from 'vite-plugin-pwa'

export default defineConfig({
    server: {
        host: '127.0.0.1',
        port: 5173,
    },

    plugins: [
        laravel({
            input: ['resources/js/app.ts'],
            ssr: 'resources/js/ssr.ts',
            refresh: true,
        }),

        tailwindcss(),

        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),

        wayfinder({
            formVariants: true,
        }),

        VitePWA({
            strategies: 'generateSW',
            registerType: 'autoUpdate',

            // Do not let the plugin inject registration into Blade.
            injectRegister: false,

            outDir: 'public/build',
            buildBase: '/build/',

            includeAssets: [
                'favicon.svg',
                'offline.html',
            ],

            manifest: {
                name: 'LIZYM Marketplace',
                short_name: 'LIZYM',
                description: 'Buy and Sell on LIZYM',
                lang: 'en',
                start_url: '/',
                scope: '/',
                display: 'standalone',
                orientation: 'portrait',
                background_color: '#ffffff',
                theme_color: '#2563eb',

                icons: [
                    {
                        src: '/pwa-192x192.png',
                        sizes: '192x192',
                        type: 'image/png',
                    },
                    {
                        src: '/pwa-512x512.png',
                        sizes: '512x512',
                        type: 'image/png',
                    },
                    {
                        src: '/pwa-512x512.png',
                        sizes: '512x512',
                        type: 'image/png',
                        purpose: 'maskable',
                    },
                ],
            },

            workbox: {
                navigateFallback: '/offline.html',

                additionalManifestEntries: [
                    {
                        url: '/offline.html',
                        revision: '1',
                    },
                ],

                globPatterns: [
                    '**/*.{js,mjs,css,html,png,jpg,jpeg,svg,webp,woff,woff2}',
                ],

                cleanupOutdatedCaches: true,
                clientsClaim: true,
                skipWaiting: true,
            },
        }),
    ],
})