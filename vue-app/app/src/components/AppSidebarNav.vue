<script setup lang="ts">
import { Folder, Forward, type LucideIcon, MoreHorizontal, Trash2 } from '@lucide/vue';
import { RouterLink } from 'vue-router';
import {
	SidebarGroup,
	SidebarGroupLabel,
	SidebarMenu,
	SidebarMenuButton,
	SidebarMenuItem,
	useSidebar,
} from '@/components/ui/sidebar';
import type { AppSidebarNavItems } from '@/types/navigation';

defineProps<{
	label: string;
	items: AppSidebarNavItems[];
}>();

const { isMobile } = useSidebar();
</script>

<template>
	<SidebarGroup class="group-data-[collapsible=icon]:hidden">
		<SidebarGroupLabel>{{ label }}</SidebarGroupLabel>
		<SidebarMenu>
			<SidebarMenuItem v-for="item in items" :key="item.title">
				<RouterLink custom :to="item.url" v-slot="{ href, isActive, navigate }">
					<SidebarMenuButton
						as-child
						:href="href"
						@click="navigate"
						:is-active="isActive">
						<component :is="item.icon" />
						<span>{{ item.title }}</span>
					</SidebarMenuButton>
				</RouterLink>
			</SidebarMenuItem>
		</SidebarMenu>
	</SidebarGroup>
</template>
