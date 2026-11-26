<template>
	<div class="px-5 p-1 flex justify-between items-center gap-2">
		<div class="relative w-full items-center">
			<Input
				type="text"
				placeholder="Search..."
				class="pl-10 focus-visible:ring-0"
				@keyup="finish" />
			<span class="absolute start-0 inset-y-0 flex items-center justify-center px-2">
				<Search class="size-6 text-muted-foreground" />
			</span>
		</div>
		<div class="flex w-auto" @click="toggle_display">
			<Button
				class="rounded-r-none border-r-0"
				:variant="!display_list ? 'outline' : 'secondary'">
				<LayoutGrid />
			</Button>
			<Button :class="['rounded-l-none']" :variant="!display_list ? 'secondary' : 'outline'">
				<List />
			</Button>
		</div>
	</div>
	<div class="flex flex-wrap px-4 py-2">
		<ProductList :products="products" :display_list="display_list" />
	</div>
</template>

<script setup lang="ts">
import axios from 'axios';
import { Search, LayoutGrid, List } from 'lucide-vue-next';

import { env } from '@/composables/env';
import { computed, reactive, ref, watch, type Reactive, type Ref } from 'vue';
import { ProductList } from '@/components/products';
import { Input } from '@/components/ui/input';
import { Button } from '@/components/ui/button';

interface Props {
	name?: string;
	id?: string;
}

const { name, id }: Props = defineProps<Props>();

const search: Ref<string> = ref('');

const display_list: Ref<boolean> = ref(true);

const api_url = computed(() => {
	let q = '?';
	q += search.value ? `filter[name]=${search.value}` : '';

	if (!id) {
		return `${env.backend_url}/api/v1/shop/products${q}`;
	} else {
		return `${env.backend_url}/api/v1/shop/${name}/${id}/products${q}`;
	}
});

const products: Reactive<ProductData[]> = reactive([]);

function toggle_display() {
	display_list.value = !display_list.value;
}

let timer: NodeJS.Timeout;

function finish(e: Event) {
	const t: HTMLInputElement = e.target as HTMLInputElement;

	clearTimeout(timer);

	timer = setTimeout(() => {
		search.value = t.value;
	}, 250);
}

watch(
	api_url,
	async (url) => {
		if (products.length !== 0) {
			products.length = 0;
		}

		const res: ProductCollection = await axios.get(url);

		products.push(...res.data.data);
	},
	{ immediate: true }
);
</script>

<style></style>
