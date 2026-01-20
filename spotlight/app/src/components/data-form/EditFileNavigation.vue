<template>
	<NavigationMenu :class="cn('w-full max-w-none')">
		<NavigationMenuList :class="cn('py-1 justify-start border-y border-dashed border-y-accent-foreground')">
			<NavigationMenuItem :class="cn('w-1/5')" v-for="item in items">
				<RouterLink custom :to="item.href" v-slot="{ href, isActive, navigate }">
					<NavigationMenuLink
						:class="
							cn(
								navigationMenuTriggerStyle(),
								'py-1 w-full h-auto text-muted-foreground',
								isActive &&
									'text-accent-foreground hover:bg-transparent focus:bg-transparent focus:text-accent-foreground'
							)
						"
						:href="href"
						@click="navigate">
						<div>
							<component :is="item.icon" :class="[isActive && 'active text-accent-foreground']" />
						</div>
						<p v-if="item.placeholder" class="text-xs">{{ item.placeholder }}</p>
					</NavigationMenuLink>
				</RouterLink>
			</NavigationMenuItem>
		</NavigationMenuList>
	</NavigationMenu>
</template>
<script setup lang="ts">
import { cn } from '@/lib/utils';
import { Move, Scaling } from 'lucide-vue-next';
import type { FunctionalComponent, Reactive } from 'vue';
import {
	NavigationMenu,
	NavigationMenuItem,
	NavigationMenuLink,
	NavigationMenuList,
	navigationMenuTriggerStyle,
} from '@/components/ui/navigation-menu';

interface NavigationMenuItems {
	href: string;
	placeholder?: string;
	icon: FunctionalComponent;
}

const items: NavigationMenuItems[] = [
	{
		href: '/new-post/edit-scale',
		placeholder: 'Scale',
		icon: Scaling,
	},
	{
		href: '/new-post/edit-move',
		placeholder: 'Move',
		icon: Move,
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
