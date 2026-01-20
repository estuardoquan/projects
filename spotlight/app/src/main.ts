import '@/css/app.css';

import axios, { type InternalAxiosRequestConfig as AxiosConfig } from 'axios';
import { computed, createApp, type App, type ComputedRef } from 'vue';

import vue from '@/App.vue';
import router from '@/router';
import { env } from '@/states/env.ts';
import { oauth_storage, oauth_check, type JWT } from '@/states/oauth.ts';

const sock = new WebSocket(`${env.websockets_url}/app`);

console.log('[sock] connecting...');

sock.onopen = (e) => {
	console.log('[sock] connected.');
};

sock.onmessage = (e) => {
	console.log(e, e.data);
};

const authorization_header: ComputedRef<string | null> = computed((): string | null => {
	const jwt: JWT | null = oauth_storage.jwt;

	if (!jwt) return null;

	return `${jwt.token_type} ${jwt.access_token}`;
});

axios.interceptors.request.use(
	(config): AxiosConfig<any> => {
		if (oauth_check.jwtIsSet) {
			config.headers['Authorization'] = authorization_header.value;
		}

		return config;
	},
	(error): Promise<never> => {
		return Promise.reject(error);
	}
);

const app: App<Element> = createApp(vue);

app.directive('scroll', {
	mounted: function (el, binding): void {
		let f = function (e: any): void {
			if (binding.value(e, el)) {
				window.removeEventListener('scroll', f);
			}
		};
		window.addEventListener('scroll', f);
	},
});

app.use(router);

app.mount('#app');
