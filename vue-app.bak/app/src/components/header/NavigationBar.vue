<template>
	<div class="px-2">
		<div class="flex justify-between items-center py-2 border-b border-dashed border-b-accent-foreground">
			<Logo class="w-1/2 sm:w-1/2 md:w-1/4 lg:w-1/5 xl:w-1/10" :svg_width="50" />
			<OAuthButton />
		</div>
	</div>
	<div class="sticky top-0 px-2 pb-2 bg-background z-10">
		<NavigationMenu :class="cn('w-full max-w-none z-20')">
			<NavigationMenuList
				:class="cn('justify-around pb-1 pt-2 border-b border-dashed border-b-accent-foreground')">
				<NavigationMenuItem :class="cn('w-1/5')" v-for="item in items">
					<RouterLink custom :to="item.href" v-slot="{ href, isActive, navigate }">
						<NavigationMenuLink
							:class="
								cn(
									navigationMenuTriggerStyle(),
									'w-full h-auto py-1 px-4 text-muted-foreground',
									isActive &&
										'text-accent-foreground hover:bg-transparent focus:bg-transparent focus:text-accent-foreground'
								)
							"
							:href="href"
							@click="navigate">
							<div>
								<component :is="item.icon" :class="[isActive && 'active text-pink-400']" />
							</div>
							<!-- <p v-if="item.placeholder" class="text-xs">{{ item.placeholder }}</p> -->
						</NavigationMenuLink>
					</RouterLink>
				</NavigationMenuItem>
			</NavigationMenuList>
		</NavigationMenu>
	</div>
</template>

<script setup lang="ts">
import { type FunctionalComponent } from 'vue';
import { cn } from '@/lib/utils';
import {
	NavigationMenu,
	NavigationMenuItem,
	NavigationMenuLink,
	NavigationMenuList,
	navigationMenuTriggerStyle,
} from '@/components/ui/navigation-menu';
import Logo from '@/components/Logo.vue';
import OAuthButton from '@/components/OAuthButton.vue';
import { Bell, CircleUserRound, House, Search, SquarePlus } from 'lucide-vue-next';

interface NavigationMenuItems {
	href: string;
	placeholder?: string;
	icon: FunctionalComponent;
}

const items: NavigationMenuItems[] = [
	{
		href: '/',
		placeholder: 'Home',
		icon: House,
	},
	{
		href: '/search',
		placeholder: 'Search',
		icon: Search,
	},
	{
		href: '/new-post',
		placeholder: 'New',
		icon: SquarePlus,
	},
	{
		href: '/notifications',
		placeholder: 'Notifications',
		icon: Bell,
	},
	{
		href: '/profile',
		placeholder: 'Profile',
		icon: CircleUserRound,
	},
];
</script>

<style scoped>
[data-slot='navigation-menu'] > div {
	width: 100% !important;
}

[data-slot='navigation-menu-link']:hover svg:not(.active) {
	color: inherit;
}
</style>
