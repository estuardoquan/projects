<script setup lang="ts">
import { ChevronRight, type LucideIcon } from '@lucide/vue';
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/components/ui/collapsible';
import {
	SidebarGroup,
	SidebarGroupLabel,
	SidebarMenu,
	SidebarMenuAction,
	SidebarMenuButton,
	SidebarMenuItem,
	SidebarMenuSub,
	SidebarMenuSubButton,
	SidebarMenuSubItem,
} from '@/components/ui/sidebar';
import type { AppSidebarNavItems } from '@/types/navigation';

// defineProps<{
// 	items: {
// 		title: string;
// 		url: string;
// 		icon?: LucideIcon;
// 		isActive?: boolean;
// 		items?: {
// 			title: string;
// 			url: string;
// 		}[];
// 	}[];
// }>();
defineProps<{
	items: AppSidebarNavItems[];
}>();
</script>

<template>
	<SidebarGroup>
		<SidebarGroupLabel>Departments</SidebarGroupLabel>
		<SidebarMenu>
			<Collapsible v-for="item in items" :key="item.title" as-child :default-open="true">
				<SidebarMenuItem>
					<RouterLink custom :to="item.url" v-slot="{ href, isActive, navigate }">
						<SidebarMenuButton
							as-child
							:tooltip="item.title"
							:href="href"
							@click="navigate"
							:is-active="isActive">
							<component :is="item.icon" />
							<span>{{ item.title }}</span>
						</SidebarMenuButton>
					</RouterLink>
					<CollapsibleTrigger as-child>
						<SidebarMenuAction class="data-[state=open]:rotate-90">
							<ChevronRight />
							<span class="sr-only">Toggle</span>
						</SidebarMenuAction>
					</CollapsibleTrigger>
					<CollapsibleContent>
						<Collapsible v-for="category in item.items" as-child :default-open="false">
							<SidebarMenuSub class="pr-0 mr-0">
								<SidebarMenuSubItem>
									<RouterLink
										custom
										:to="category.url"
										v-slot="{ href, isActive, navigate }">
										<SidebarMenuButton
											as-child
											:tooltip="category.title"
											:href="href"
											@click="navigate"
											:is-active="isActive">
											<span>{{ category.title }}</span>
										</SidebarMenuButton>
									</RouterLink>
									<CollapsibleTrigger as-child>
										<SidebarMenuAction class="data-[state=open]:rotate-90">
											<ChevronRight />
											<span class="sr-only">Toggle</span>
										</SidebarMenuAction>
									</CollapsibleTrigger>
									<CollapsibleContent>
										<SidebarMenuSub class="pr-0 mr-0">
											<SidebarMenuSubItem
												v-for="subcategory in category.items">
												<RouterLink
													custom
													:to="subcategory.url"
													v-slot="{ href, isActive, navigate }">
													<SidebarMenuSubButton
														as-child
														:href="href"
														@click="navigate"
														size="sm"
														:is-active="isActive">
														<span>{{ subcategory.title }}</span>
													</SidebarMenuSubButton>
												</RouterLink>
											</SidebarMenuSubItem>
										</SidebarMenuSub>
									</CollapsibleContent>
								</SidebarMenuSubItem>
							</SidebarMenuSub>
						</Collapsible>
					</CollapsibleContent>
				</SidebarMenuItem>
			</Collapsible>
		</SidebarMenu>
	</SidebarGroup>
</template>
