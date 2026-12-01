import type { LucideIcon } from '@lucide/vue';

export interface AppSidebarNavItems {
	title: string;
	url: string;
	icon?: LucideIcon;
	items?: {
		title: string;
		url: string;
		items?: {
			title: string;
			url: string;
		}[];
	}[];
}
