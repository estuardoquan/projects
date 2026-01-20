<script setup lang="ts">
import {
	BadgeCheck,
	Bell,
	ChevronsUpDown,
	ClipboardPenLine,
	CreditCard,
	LogIn,
	LogOut,
	Settings,
	Sparkles,
} from 'lucide-vue-next';

import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import {
	DropdownMenu,
	DropdownMenuContent,
	DropdownMenuGroup,
	DropdownMenuItem,
	DropdownMenuLabel,
	DropdownMenuSeparator,
	DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
	SidebarMenu,
	SidebarMenuButton,
	SidebarMenuItem,
	useSidebar,
} from '@/components/ui/sidebar';
import { oauth_check, passport_pkce_logout, passport_pkce_redirect } from '@/composables/oauth';
import { env } from '@/composables/env';
import axios from 'axios';

const props = defineProps<{
	user: UserData;
}>();

const { isMobile } = useSidebar();
</script>

<template>
	<SidebarMenu>
		<SidebarMenuItem>
			<DropdownMenu>
				<DropdownMenuTrigger as-child>
					<SidebarMenuButton
						size="lg"
						class="data-[state=open]:bg-sidebar-accent data-[state=open]:text-sidebar-accent-foreground">
						<Avatar class="h-8 w-8 rounded-lg">
							<!-- <AvatarImage
								v-if="user.avatar"
								:src="user.avatar"
								:alt="user.name" /> -->
							<AvatarFallback class="rounded-lg bg-red-500">
								{{ user.attributes.name.charAt(0) }}
							</AvatarFallback>
						</Avatar>
						<div class="grid flex-1 text-left text-sm leading-tight">
							<span class="truncate font-medium">{{ user.attributes.name }}</span>
							<span v-if="user.attributes.email" class="truncate text-xs">{{
								user.attributes.email
							}}</span>
						</div>
						<ChevronsUpDown class="ml-auto size-4" />
					</SidebarMenuButton>
				</DropdownMenuTrigger>

				<DropdownMenuContent
					v-if="oauth_check.ready"
					class="w-[--reka-dropdown-menu-trigger-width] min-w-56 rounded-lg"
					:side="isMobile ? 'bottom' : 'right'"
					align="end"
					:side-offset="4">
					<a :href="`${env.backend_url}/register`">
						<DropdownMenuItem>
							<ClipboardPenLine />
							Register
						</DropdownMenuItem>
					</a>
					<DropdownMenuSeparator />
					<DropdownMenuItem @click="passport_pkce_redirect">
						<LogIn />
						Log in
					</DropdownMenuItem>
				</DropdownMenuContent>

				<DropdownMenuContent
					v-if="oauth_check.authenticated"
					class="w-[--reka-dropdown-menu-trigger-width] min-w-56 rounded-lg"
					:side="isMobile ? 'bottom' : 'right'"
					align="end"
					:side-offset="4">
					<DropdownMenuLabel class="p-0 font-normal">
						<div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
							<Avatar class="h-8 w-8 rounded-lg">
								<!-- <AvatarImage
								v-if="user.avatar"
								:src="user.avatar"
								:alt="user.name" /> -->
								<AvatarFallback class="rounded-lg">
									{{ user.attributes.name.charAt(0) }}
								</AvatarFallback>
							</Avatar>
							<div class="grid flex-1 text-left text-sm leading-tight">
								<span class="truncate font-medium">{{
									user.attributes.name
								}}</span>
								<span v-if="user.attributes.email" class="truncate text-xs">{{
									user.attributes.email
								}}</span>
							</div>
						</div>
					</DropdownMenuLabel>
					<DropdownMenuSeparator />
					<a :href="`${env.backend_url}/settings`">
						<DropdownMenuItem>
							<Settings />
							Settings
						</DropdownMenuItem>
					</a>
					<DropdownMenuSeparator />
					<DropdownMenuItem @click="passport_pkce_logout">
						<LogOut />
						Log out
					</DropdownMenuItem>
				</DropdownMenuContent>
			</DropdownMenu>
		</SidebarMenuItem>
	</SidebarMenu>
</template>
