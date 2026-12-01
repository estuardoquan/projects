import { computed, reactive, watch, type ComputedRef, type Reactive } from 'vue';
import { get_storage_item, set_storage_item, remove_storage_item } from '@/composables/storage.ts';
import axios from 'axios';
import { env } from './env';
import { encode_sha256, strgen } from './helpers';

export interface JWT {
	token_type: string;
	expires_in: number;
	access_token: string;
	refresh_token: string;
}

export interface OAuthStorage {
	jwt: JWT | null;
	state: string | null;
	verifier: string | null;
	clear(...items: string[]): void;
	clear_all(): void;
}

export interface OAuthCheck {
	jwtIsNotSet: ComputedRef<boolean>;
	jwtIsSet: ComputedRef<boolean>;
	stateIsNotSet: ComputedRef<boolean>;
	stateIsSet: ComputedRef<boolean>;
	verifierIsNotSet: ComputedRef<boolean>;
	verifierIsSet: ComputedRef<boolean>;
	ready: ComputedRef<boolean>;
	pending: ComputedRef<boolean>;
	authenticated: ComputedRef<boolean>;
}

/**
 * Without the reactive wrap around oauth_storage, oauth_check wont update.
 * clear() method has to set property to null before removing from Storage.
 */
export const oauth_storage: Reactive<OAuthStorage> = reactive({
	set jwt(value: JWT | null) {
		set_storage_item('jwt', value);
	},
	get jwt(): JWT | null {
		return get_storage_item('jwt');
	},
	set state(value: string | null) {
		set_storage_item('state', value);
	},
	get state(): string | null {
		return get_storage_item('state');
	},
	set verifier(value: string | null) {
		set_storage_item('verifier', value);
	},
	get verifier(): string | null {
		return get_storage_item('verifier');
	},
	clear(...items: string[]): void {
		for (const item of items) {
			switch (item) {
				case 'jwt':
					oauth_storage.jwt = null;
					break;
				case 'state':
					oauth_storage.state = null;
					break;
				case 'verifier':
					oauth_storage.verifier = null;
					break;
				default:
					break;
			}

			remove_storage_item(item);
		}
	},
	clear_all(): void {
		oauth_storage.clear('jwt', 'state', 'verifier');
	},
});

export const oauth_check: Reactive<OAuthCheck> = reactive({
	jwtIsNotSet: computed(function (): boolean {
		return !oauth_storage.jwt;
	}),
	jwtIsSet: computed(function (): boolean {
		return !oauth_check.jwtIsNotSet;
	}),
	stateIsNotSet: computed(function (): boolean {
		return !oauth_storage.state;
	}),
	stateIsSet: computed(function (): boolean {
		return !oauth_check.stateIsNotSet;
	}),
	verifierIsNotSet: computed(function (): boolean {
		return !oauth_storage.verifier;
	}),
	verifierIsSet: computed(function (): boolean {
		return !oauth_check.verifierIsNotSet;
	}),
	ready: computed(function (): boolean {
		const check: boolean =
			oauth_check.jwtIsNotSet && oauth_check.stateIsNotSet && oauth_check.verifierIsNotSet;

		return check;
	}),
	pending: computed(function (): boolean {
		const path_is_callback: boolean = window.location.pathname !== '/auth/callback';

		const check: boolean =
			oauth_check.jwtIsNotSet && oauth_check.stateIsSet && oauth_check.verifierIsSet;

		return path_is_callback && check;
	}),
	authenticated: computed(function (): boolean {
		const check: boolean =
			oauth_check.jwtIsSet && oauth_check.stateIsNotSet && oauth_check.verifierIsNotSet;

		return check;
	}),
});

export const GUEST_USER = {
	attributes: {
		name: 'Guest',
		email: '',
	},
	id: '',
	type: '',
};

export const user: Reactive<UserData> = reactive({ ...GUEST_USER });

export const authorization_header: ComputedRef<string | null> = computed((): string | null => {
	const jwt: JWT | null = oauth_storage.jwt;

	if (!jwt) return null;

	return `${jwt.token_type} ${jwt.access_token}`;
});

export function passport_pkce_redirect(): void {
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

	window.location.href = login_url.value;
}

export function passport_pkce_logout(): void {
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

if (oauth_check.pending) oauth_storage.clear_all();
