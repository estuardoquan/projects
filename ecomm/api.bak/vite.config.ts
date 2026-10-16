import { defineConfig, loadEnv, type UserConfig } from "vite";
import vue from "@vitejs/plugin-vue";
import laravel from "laravel-vite-plugin";
import smallstep from "vite-plugin-smallstep";
import path from "path";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig(async (): Promise<UserConfig> => {
    return {
        server: {
            host: true,
            port: 5173,
            hmr: {
                host: process.env.VITECONFIG_HMR_HOST,
                clientPort: process.env.VITECONFIG_HMR_CLIENTPORT,
            },
        },
        resolve: {
            alias: {
                "@": path.resolve(__dirname, "./resources"),
            },
        },
        plugins: [
            laravel({
                input: [
                    path.resolve(__dirname, "./resources/ts/app.ts"),
                    // path.resolve(__dirname, "./resources/js/login.js"),
                ],
                refresh: true,
            }),
            smallstep({
                steppath: process.env.VITECONFIG_STEPPATH,
            }),
            tailwindcss(),
            vue(),
        ],
    };
});
