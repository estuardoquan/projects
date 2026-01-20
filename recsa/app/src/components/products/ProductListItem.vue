<template>
	<div
		:class="[
			'w-full flex',
			display_list ? 'flex-row @container' : 'flex-col border rounded-md',
		]">
		<RouterLink
			:to="`/products/${product.id}`"
			:class="[
				display_list ? 'w-1/3 max-w-30 rounded-md' : 'w-full rounded-t-md',
				'bg-white',
			]">
			<img
				:class="[
					'aspect-square object-scale-down scale-75 bg-white',
					display_list ? 'rounded-md' : 'w-full rounded-t-md',
				]"
				:src="product.attributes.default_file"
				alt="" />
		</RouterLink>
		<div
			:class="[display_list ? 'w-2/3 grow' : 'w-full', 'p-2 flex flex-col justify-between']">
			<div class="w-full">
				<p class="truncate">
					{{ product.attributes.name }}
				</p>

				<div class="flex gap-1 justify-start items-center">
					<span class="text-xs text-muted-foreground p-1"> x{{ multiplier }} </span>
					<span
						v-for="value of product_variants.values()"
						class="text-xs text-muted-foreground border rounded p-1">
						{{ value.active }}
					</span>
					<span v-if="product_plus.length > 1" class="text-xs text-muted-foreground p-1">
						<Boxes :size="16" />
					</span>
				</div>
				<!-- <p class="relative w-full text-xs h-12 overflow-hidden py-2">
					{{ product.attributes.description }}
					<span
						class="absolute top-0 right-0 bottom-0 left-0 bg-linear-to-b via-background/75 to-background" />
				</p> -->
			</div>

			<div class="w-full flex justify-between items-center">
				<div>{{ price }}</div>
				<div class="w-auto flex gap-2 self-end">
					<DropdownMenu>
						<DropdownMenuTrigger as-child>
							<Ellipsis class="size-5" />
							<span class="sr-only">More</span>
						</DropdownMenuTrigger>
						<DropdownMenuContent class="w-48 rounded-lg" side="bottom" align="end">
							<DropdownMenuItem @click="add_to_cart">
								<Plus class="text-muted-foreground" />
								<span>Add</span>
							</DropdownMenuItem>
							<DropdownMenuSeparator />
							<RouterLink :to="`/products/${product.id}`">
								<DropdownMenuItem>
									<Forward class="text-muted-foreground" />
									<span>View</span>
								</DropdownMenuItem>
							</RouterLink>
						</DropdownMenuContent>
					</DropdownMenu>
				</div>
			</div>
		</div>
	</div>
</template>

<script setup lang="ts">
import axios from 'axios';
import { Boxes, Ellipsis, Forward, Plus } from 'lucide-vue-next';
import { computed, reactive, watch, type ComputedRef, type Reactive } from 'vue';

import { order_storage } from '@/composables/cart';
import {
	DropdownMenu,
	DropdownMenuContent,
	DropdownMenuItem,
	DropdownMenuSeparator,
	DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import type { ProductVariantMap } from '.';
import { currencyFormatter } from '@/composables/helpers';
import { env } from '@/composables/env';

interface Props {
	display_list: boolean;
	product: ProductData;
}

const { product, display_list }: Props = defineProps<Props>();

const product_plus: Reactive<PlusData[]> = reactive([]);
const product_variants: Reactive<ProductVariantMap> = reactive(new Map());

const price: ComputedRef<string> = computed(() => {
	const p = product.attributes.multiplier * plus_price.value;

	return currencyFormatter.format(p);
});

const plus_price: ComputedRef<number> = computed(() => {
	return product_plus.reduce((m: number, n: PlusData) => m + n.attributes.price, 0);
});

const multiplier: ComputedRef<number> = computed(() => {
	return product.attributes.multiplier ? product.attributes.multiplier : 1;
});

// const api_product_default_file: ComputedRef<string> = computed(() => {
// 	return `${env.backend_url}/api/v1/shop/files/${product.attributes.default_file}`;
// });

// axios.get(api_product_default_file.value).then((res: any) => {
// 	console.log(res.data.data);
// });

const api_product_variants: ComputedRef<string> = computed(() => {
	const q = '?sort=key,order';

	return `${product.links.self}/variants${q}`;
});

if (product.meta.hasFiles === 0) {
	console.log(product.attributes.name);
}

if (product.meta.hasVariants) {
	axios
		.get(api_product_variants.value)
		.then((res: ProductVariantCollection) => {
			res.data.data.forEach((e: ProductVariantData): void => {
				const a = { ...e.attributes };
				const variant = product_variants.get(a.key);

				if (variant) {
					if (a.default) {
						variant.active = a.value;
						variant.default = a.default;
					}

					variant.options.push(a.value);
				} else {
					product_variants.set(a.key, {
						active: a.value,
						default: false,
						open: false,
						options: [a.value],
					});
				}
			});
		})
		.catch();
}

const product_variants_filter: ComputedRef<string> = computed(() => {
	return [...product_variants].reduce((m: string, [k, v]) => {
		return m + `filter[variants][${k}]=${v.active}`;
	}, '?');
});

if (product.meta.hasPlus) {
	const immediate: ComputedRef<boolean> = computed(() => {
		const { hasPlus, hasVariants } = product.meta;

		return hasPlus === 1 && !hasVariants;
	});

	const api_product_plus: ComputedRef<string> = computed(() => {
		const q = product_variants_filter.value;

		return `${product.links.self}/plus${q}`;
	});

	watch(
		api_product_plus,
		async (url: string) => {
			if (product_plus.length !== 0) {
				product_plus.length = 0;
			}

			try {
				const res: PlusCollection = await axios.get(url);
				product_plus.push(...res.data.data);
			} catch (error) {}
		},
		{ immediate: immediate.value }
	);
}

function add_to_cart() {
	const active_variants = [...product_variants].map(([a, b]) => {
		return b.active;
	});

	order_storage.add_order_detail({
		plus: [...product_plus],
		product: { ...product },
		quantity: 1,
		variants: active_variants,
	});
}
</script>

<style></style>
