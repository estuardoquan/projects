<template>
	<div class="callback d-flex flex-column align-items-center justify-content-center">
		<Loading class="mb-2" />
	</div>
</template>

<script setup lang="ts">
import axios from 'axios';
import { computed, onMounted, type ComputedRef } from 'vue';
import { useRouter, type Router } from 'vue-router';

import { env } from '@/composables/env';
import { oauth_storage } from '@/composables/oauth';

import Loading from '@/components/Loading.vue';

interface TokenRequest {
	grant_type: string;
	client_id: string;
	redirect_uri: string;
	code: string;
	code_verifier: string;
}

const router: Router = useRouter();
const l: Location = window.location;

onMounted((): void => {
	const api_url: string | undefined = env.backend_url;
	const client: string | undefined = env.oauth_client;

	if (!api_url || !client) {
		console.log('Please check:', 'ENV variables VITE_API_URL | VITE_OAUTH_CLIENT are well configured');

		return;
	}

	const q: URLSearchParams = new URLSearchParams(l.search);
	const code: string | null = q.get('code');
	const state: string | null = q.get('state');

	const state_matches: ComputedRef<boolean> = computed(() => oauth_storage.state === state);

	if (!code || !state_matches.value) {
		oauth_storage.clear_all();
		router.push('/');

		return;
	}
	const token_url = `${api_url}/oauth/token`;
	const t: ComputedRef<TokenRequest | null> = computed(() => {
		const verifier: string | null = oauth_storage.verifier;

		if (!verifier) return null;

		return {
			grant_type: 'authorization_code',
			client_id: client,
			redirect_uri: `${l.origin}/auth/callback`,
			code: code,
			code_verifier: verifier,
		};
	});

	axios
		.post(token_url, t.value)
		.then((res) => {
			oauth_storage.clear('state', 'verifier');
			oauth_storage.jwt = res.data;
			router.replace('/');
		})
		.catch((err) => {
			console.log('err: ', err);
		});
});
</script>

<style lang="css">
.callback {
	position: relative;
	top: 40vh;
	color: #f07178;
}
</style>
