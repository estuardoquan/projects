interface ImportMetaEnv {
	readonly VITE_API_URL?: string;
	readonly VITE_BASE_URL?: string;
	readonly VITE_SOCK_URL?: string;
	readonly VITE_OAUTH_CLIENT?: string;
	readonly VITE_OAUTH_CLIENT_TEST?: string;
	readonly VITE_OAUTH_SCOPES?: string;
}

interface ImportMeta {
	readonly env: ImportMetaEnv;
}
