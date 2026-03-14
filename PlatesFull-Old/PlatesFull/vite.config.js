import { defineConfig, loadEnv } from "vite";
import react from "@vitejs/plugin-react";
import tailwindcss from "@tailwindcss/vite";

// https://vite.dev/config/
export default defineConfig(({ mode, command }) => {
    const env = loadEnv(mode, process.cwd(), "");
    Object.assign(process.env, env);

    // Only set base for production builds — dev server stays at '/'
    const isProd = command === 'build';

    return {
        plugins: [
            react(),
            tailwindcss(),
        ],
        // In production, assets are served from /frontend-dist/
        // In dev, everything is at /
        base: isProd ? '/frontend-dist/' : '/',
        server: {
            // Proxy /api/* requests to the PHP backend
            proxy: {
                '/api': {
                    target: 'https://uat3.platesfull.com',
                    changeOrigin: true,
                    secure: false,
                },
            },
        },
        build: {
            outDir: '../../PlatesFull-New/public_html/frontend-dist',
            emptyOutDir: true,
        },
    };
});
