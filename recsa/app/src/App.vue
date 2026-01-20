<template>
	<SidebarProvider vaul-drawer-wrapper :defaultOpen="true" class="">
		<AppSidebar class="left-auto" side="left" />
		<SidebarInset>
			<div class="px-3 pb-3">
				<div
					class="flex justify-between items-center pt-2 pb-1 border-b border-dashed border-b-accent-foreground">
					<div class="flex items-center gap-2">
						<SidebarTrigger class="p-3 w-auto h-auto" />
						<img src="/public/recsa_logo.png" alt="" class="max-w-30" />
					</div>
					<OrderDrawer />
				</div>
			</div>
			<RouterView />
		</SidebarInset>
	</SidebarProvider>
</template>

<script setup lang="ts">
import AppSidebar from '@/components/AppSidebar.vue';
import { SidebarProvider, SidebarTrigger, SidebarInset } from '@/components/ui/sidebar';
import { OrderDrawer } from '@/components/order';
</script>

<style lang="css"></style>
