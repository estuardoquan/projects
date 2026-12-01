<template>
	<Sidebar v-bind="props">
		<SidebarHeader>
			<SidebarMenu>
				<SidebarMenuItem>
					<a :href="api_url">
						<SidebarMenuButton as-child size="lg">
							<div>
								<div
									class="flex aspect-square size-8 items-center justify-center rounded-lg bg-muted text-accent-foreground">
									<House class="size-5" />
								</div>
								<div class="grid flex-1 text-left text-sm leading-tight">
									<span class="truncate font-medium">Home</span>
									<span class="truncate text-xs">RECSA</span>
								</div>
							</div>
						</SidebarMenuButton>
					</a>
				</SidebarMenuItem>
			</SidebarMenu>
		</SidebarHeader>
		<SidebarContent>
			<AppSidebarNav label="Products" :items="products" />
			<NavMain label="Departments" :items="departments" />
			<AppSidebarNav label="Providers" :items="providers" />
			<NavSecondary :items="data.navSecondary" class="mt-auto" />
		</SidebarContent>
		<SidebarFooter>
			<NavUser :user="data.user" />
		</SidebarFooter>
	</Sidebar>
</template>

<script setup lang="ts">
import axios from 'axios';
import { House, LifeBuoy, Send } from '@lucide/vue';
import { computed, reactive, watch, type ComputedRef, type Reactive } from 'vue';

import AppSidebarNav from '@/components/AppSidebarNav.vue';
import NavSecondary from '@/components/NavSecondary.vue';
import NavUser from '@/components/NavUser.vue';
import {
	Sidebar,
	SidebarContent,
	SidebarFooter,
	SidebarHeader,
	SidebarMenu,
	SidebarMenuButton,
	SidebarMenuItem,
	type SidebarProps,
} from '@/components/ui/sidebar';
import { env } from '@/composables/env';
import type { AppSidebarNavItems } from '@/types/navigation';
import { authorization_header, GUEST_USER, oauth_check, user } from '@/composables/oauth';
import NavMain from './NavMain.vue';

const props = withDefaults(defineProps<SidebarProps>(), {
	variant: 'inset',
});

const departments: Reactive<AppSidebarNavItems[]> = reactive([]);
const providers: Reactive<AppSidebarNavItems[]> = reactive([]);

const products: AppSidebarNavItems[] = [
	{
		title: 'All Products',
		url: '/',
	},
];

const api_url: ComputedRef<string> = computed(() => {
	return env.backend_url ? env.backend_url : '';
});

axios
	.get(`${api_url.value}/api/v1/shop/departments?include=categories,categories.subcategories`)
	.then((res: any): void => {
		const included_categories = new Map();
		const included_subcategories = new Map();

		res.data.included.forEach((e: any): void => {
			switch (e.type) {
				case 'categories':
					included_categories.set(e.id, {
						title: e.attributes.name,
						url: `/categories/${e.id}`,
						items: e.relationships.subcategories.data,
					});
					break;
				case 'subcategories':
					included_subcategories.set(e.id, {
						title: e.attributes.name,
						url: `/subcategories/${e.id}`,
					});
					break;

				default:
					break;
			}
		});

		res.data.data.forEach((e: any): void => {
			const categories = e.relationships.categories.data.map((e: any) => {
				return included_categories.get(e.id);
			});

			categories.forEach((e: any) => {
				e.items = e.items.map((e: any) => {
					return included_subcategories.get(e.id);
				});
			});

			departments.push({
				title: e.attributes.name,
				url: `/departments/${e.id}`,
				items: categories,
			});
		});
	})
	.catch((err): void => {
		console.log(err);
	});

axios
	.get(`${api_url.value}/api/v1/shop/providers?fields[providers]=name`)
	.then((res: any) => {
		providers.push(
			...res.data.data.map((e: any) => {
				return {
					title: e.attributes.name,
					url: `/providers/${e.id}`,
				};
			})
		);
	})
	.catch((err): void => {
		console.log(err);
	});

watch(
	() => oauth_check.authenticated,
	(check) => {
		if (check) {
			axios
				.get(`${env.backend_url}/api/v1/shop/users/whoami`, {
					headers: {
						Authorization: authorization_header.value,
					},
				})
				.then((res: UserResource) => {
					Object.assign(user, { ...res.data.data });
				})
				.catch((err) => {
					console.log(err);
				});
		} else {
			Object.assign(user, { ...GUEST_USER });
		}
	},
	{
		immediate: true,
	}
);

const data = {
	user: user,
	navSecondary: [
		{
			title: 'Support',
			url: '#',
			icon: LifeBuoy,
		},
		{
			title: 'Feedback',
			url: '#',
			icon: Send,
		},
	],
};
</script>
