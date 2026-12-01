declare namespace NodeJS {
	interface ProcessEnv {
		readonly VCONF_HMR_HOST?: string;
		readonly VCONF_HMR_CLIENTPORT?: string;
		readonly VCONF_HTTPS_PATH?: string;
	}
}
