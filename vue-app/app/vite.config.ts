import { fileURLToPath, URL } from 'node:url';
import { defineConfig } from 'vite';
import https from 'vite-plugin-https';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig(async () => {
	const clientPort: number | undefined = process.env.VCONF_HMR_CLIENTPORT
		? Number(process.env.VCONF_HMR_CLIENTPORT)
		: undefined;

	return {
		server: {
			host: true,
			port: 5173,
			hmr: {
				host: process.env.VCONF_HMR_HOST,
				clientPort,
			},
		},
		resolve: {
			alias: {
				'~': fileURLToPath(new URL('./node_modules', import.meta.url)),
				'@': fileURLToPath(new URL('./src', import.meta.url)),
			},
		},
		plugins: [
			vue(),
			tailwindcss(),
			https({
				...(process.env.VCONF_HTTPS_PATH && { path: process.env.VCONF_HTTPS_PATH }),
			}),
		],
	};
});
