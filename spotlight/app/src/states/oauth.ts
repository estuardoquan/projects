import { computed, reactive, type ComputedRef, type Reactive } from 'vue';
import { get_storage_item, set_storage_item, remove_storage_item } from '@/states/storage.ts';

interface JWT {
	token_type: string;
	expires_in: number;
	access_token: string;
	refresh_token: string;
}

interface OAuthStorage {
	jwt: JWT | null;
	state: string | null;
	verifier: string | null;
	clear(...items: string[]): void;
	clear_all(): void;
}

interface OAuthCheck {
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
const oauth_storage: Reactive<OAuthStorage> = reactive({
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
		for (let i = 0; i < items.length; i++) {
			let item = items[i];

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

// console.log(oauth_storage.jwt);

const oauth_check: Reactive<OAuthCheck> = reactive({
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
		const check: boolean = oauth_check.jwtIsNotSet && oauth_check.stateIsNotSet && oauth_check.verifierIsNotSet;

		return check;
	}),
	pending: computed(function (): boolean {
		const path_is_callback: boolean = window.location.pathname !== '/auth/callback';

		const check: boolean = oauth_check.jwtIsNotSet && oauth_check.stateIsSet && oauth_check.verifierIsSet;

		return path_is_callback && check;
	}),
	authenticated: computed(function (): boolean {
		const check: boolean = oauth_check.jwtIsSet && oauth_check.stateIsNotSet && oauth_check.verifierIsNotSet;

		return check;
	}),
});

export { type JWT, type OAuthStorage, type OAuthCheck, oauth_check, oauth_storage };
