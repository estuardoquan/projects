<template>
	<Drawer>
		<DrawerTrigger>
			<Button size="icon" variant="ghost" class="p-3 w-auto h-auto relative">
				<!-- <span
					v-if="order_map.size"
					class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-700 opacity-75" /> -->
				<span
					v-if="order_map.size"
					class="relative inline-flex size-3 rounded-full bg-red-500" />
				<ShoppingBag class="size-6" />
			</Button>
		</DrawerTrigger>
		<DrawerContent class="2xl:w-1/2 lg:w-4/5 m-auto">
			<div class="overflow-scroll relative no-scrollbar">
				<DrawerHeader class="sticky top-0 bg-background">
					<DrawerTitle>Proceed to checkout</DrawerTitle>
					<DrawerDescription>This action cannot be undone.</DrawerDescription>
				</DrawerHeader>
				<OrderDrawerItem
					v-if="order_map.size !== 0"
					v-for="[k, v] of order_map.entries()"
					:hash="k"
					:plus="v.plus"
					:product="v.product"
					:quantity="v.quantity"
					:variants="v.variants" />
				<DrawerFooter>
					<Button
						@click="
							oauth_check.authenticated ? submit_order() : passport_pkce_redirect()
						">
						Submit
					</Button>
					<DrawerClose>
						<Button variant="outline" class="w-full"> Cancel </Button>
					</DrawerClose>
				</DrawerFooter>
			</div>
		</DrawerContent>
	</Drawer>
</template>

<script setup lang="ts">
import {
	Drawer,
	DrawerClose,
	DrawerContent,
	DrawerDescription,
	DrawerFooter,
	DrawerHeader,
	DrawerTitle,
	DrawerTrigger,
} from '@/components/ui/drawer';
import { create_order, create_order_detail, order_map, order_storage } from '@/composables/cart';
import { Button } from '../ui/button';
import { ShoppingBag, ShoppingCart } from 'lucide-vue-next';
import { OrderDrawerItem } from '.';
import { env } from '@/composables/env';
import { oauth_check, passport_pkce_redirect } from '@/composables/oauth';

async function submit_order() {
	let order_data: OrderData | null = null;
	const res: OrderResource | null = await create_order();

	if (!res) return;

	order_data = res.data.data;

	let error = 0;

	for (const [k, v] of order_map) {
		const res: OrderDetailResource | null = await create_order_detail(v, order_data);

		error = error | Number(!res);
	}

	if (!error) {
		order_storage.clear_all();
		window.location.href = `${env.backend_url}/checkout/${order_data.id}`;
	}
}
</script>
