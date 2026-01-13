import { defineConfig, loadEnv } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd(), "VITE_");

    const port = Number(env.VITE_PORT || 5173);

    const host = env.VITE_HOST || undefined;

    const hmrHost = env.VITE_HMR_HOST || undefined;

    return {
        plugins: [
            laravel({
                input: ["resources/css/app.css", "resources/js/app.js"],
                refresh: true,
            }),
        ],
        server: {
            host,
            port,
            strictPort: true,
            ...(hmrHost ? { hmr: { host: hmrHost, port } } : {}),
        },
    };
});
