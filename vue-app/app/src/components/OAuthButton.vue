<template>
	<!-- <Button @click="passport_pkce_redirect" v-if="oauth_check.ready"> -->
	<span> Login </span>
	<!-- </Button> -->
	<!-- <Button @click="passport_pkce_logout" v-if="oauth_check.authenticated">
		<span>Logout</span>
	</Button> -->
</template>

<script setup lang="ts">
import axios from 'axios';
import { computed, onMounted, type ComputedRef } from 'vue';

import { env } from '@/composables/env';
import { encode_sha256, strgen } from '@/composables/helpers';
import { oauth_storage, oauth_check } from '@/composables/oauth';

import Button from './ui/button/Button.vue';

function passport_pkce_redirect(e: Event): void {
	e.preventDefault();

	const client: string | undefined = env.oauth_client;

	if (!client || !env.backend_url || !oauth_check.ready) {
		console.log(
			'Please check:',
			'ENV variables VITE_API_URL | VITE_OAUTH_CLIENT are well configured',
			'OAUTH STORAGE items are properly set for READY state'
		);
		return;
	}

	const login_url: ComputedRef<string | null> = computed(() => {
		const redirect: string = `${window.location.origin}/auth/callback`;
		const response_type: string = 'code';
		const scope: string = env.oauth_scopes;
		const state: string | null = oauth_storage.state;
		const verifier: string | null = oauth_storage.verifier;

		if (!state || !verifier) return null;

		const challenge = encode_sha256(verifier);

		let next = String(`${env.backend_url}/oauth/authorize?`);
		next += `client_id=${client}&`;
		next += `redirect_uri=${redirect}&`;
		next += `response_type=${response_type}&`;
		next += `scope=${scope}&`;
		next += `state=${state}&`;
		next += `code_challenge=${challenge}&code_challenge_method=S256`;

		return next;
	});

	oauth_storage.state = strgen(40);
	oauth_storage.verifier = strgen(128);

	if (!login_url.value) return;

	// console.log(login_url.value);

	window.location.href = login_url.value;
}

function passport_pkce_logout(e: Event): void {
	e.preventDefault();

	if (!env.backend_url) return;

	const logout_url: string = `${env.backend_url}/api/logout`;

	axios
		.post(logout_url)
		.then((res): void => {
			oauth_storage.clear('jwt');
		})
		.catch((err): void => {
			console.log(err);
		});
}

onMounted((): void => {
	if (oauth_check.pending) oauth_storage.clear_all();
});
</script>

<style></style>
