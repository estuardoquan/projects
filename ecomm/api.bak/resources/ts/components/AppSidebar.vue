<script setup lang="ts">
import NavFooter from '@/ts/components/NavFooter.vue';
import NavMain from '@/ts/components/NavMain.vue';
import NavUser from '@/ts/components/NavUser.vue';
import {
	Sidebar,
	SidebarContent,
	SidebarFooter,
	SidebarHeader,
	SidebarMenu,
	SidebarMenuButton,
	SidebarMenuItem,
} from '@/ts/components/ui/sidebar';
import type { NavItem } from '@/ts/types';
import { Link } from '@inertiajs/vue3';
import { BookOpen, Folder, LayoutGrid, List } from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';

const mainNavItems: NavItem[] = [
	{
		title: 'Dashboard',
		href: '/dashboard',
		icon: LayoutGrid,
	},
	{
		title: 'Orders',
		href: '/orders',
		icon: List,
	},
];

const footerNavItems: NavItem[] = [
	// {
	// 	title: 'Github Repo',
	// 	href: 'https://github.com/laravel/vue-starter-kit',
	// 	icon: Folder,
	// },
	// {
	// 	title: 'Documentation',
	// 	href: 'https://laravel.com/docs/starter-kits#vue',
	// 	icon: BookOpen,
	// },
];
</script>

<template>
	<Sidebar collapsible="icon" variant="inset">
		<SidebarHeader>
			<SidebarMenu>
				<SidebarMenuItem>
					<SidebarMenuButton size="lg" as-child>
						<Link href="/">
							<AppLogo />
						</Link>
					</SidebarMenuButton>
				</SidebarMenuItem>
			</SidebarMenu>
		</SidebarHeader>

		<SidebarContent>
			<NavMain :items="mainNavItems" />
		</SidebarContent>

		<SidebarFooter>
			<NavFooter :items="footerNavItems" />
			<NavUser />
		</SidebarFooter>
	</Sidebar>
	<slot />
</template>
