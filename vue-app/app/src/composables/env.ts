import { computed, reactive, type ComputedRef, type Reactive } from 'vue';

const e: ImportMetaEnv = import.meta.env;

interface AppEnv {
	base_url: ComputedRef<string>;
	backend_url: string | undefined;
	websockets_url: string | undefined;
	oauth_client: ComputedRef<string | undefined>;
	oauth_scopes: ComputedRef<string>;
}

export const env: Reactive<AppEnv> = reactive({
	base_url: computed(() => {
		return e.VITE_BASE_URL ? e.VITE_BASE_URL : 'http://localhost:3000';
	}),
	backend_url: e.VITE_API_URL,
	websockets_url: e.VITE_SOCK_URL,
	oauth_client: computed(() => {
		const origin: string = window.location.origin;

		return origin === env.base_url ? e.VITE_OAUTH_CLIENT : e.VITE_OAUTH_CLIENT_TEST;
	}),
	oauth_scopes: computed(() => {
		return e.VITE_OAUTH_SCOPES ? e.VITE_OAUTH_SCOPES : '';
	}),
});
