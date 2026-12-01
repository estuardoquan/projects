<template>
	<div>
		<div class="flex justify-between pb-3 text-xl items-end font-semibold">
			<p>{{ product.attributes.name }}</p>
		</div>
		<p class="pb-4">{{ product.attributes.description }}</p>
		<p class="text-xl">
			{{ quantity_valid ? total : price }}
		</p>
		<div class="px-1 w-full flex justify-between items-end text-xs text-muted-foreground">
			<span> x{{ multiplier }} </span>
			<span
				v-if="quantity_valid && quantity !== 1"
				class="line-through decoration-destructive">
				{{ price }}
			</span>
		</div>
	</div>
	<div>
		<Collapsible
			v-for="[key, value] of product_variants.entries()"
			v-model:open="value.open"
			class="w-full space-y-2">
			<CollapsibleTrigger as-child>
				<div class="px-2 py-3 text-sm flex items-center justify-between cursor-pointer">
					<h4 class="">
						{{ key }}
					</h4>
					<ChevronsUpDown class="size-3" />
					<span class="sr-only">Toggle</span>
				</div>
			</CollapsibleTrigger>
			<div v-if="!value.open" class="rounded-md border px-4 py-3 font-mono text-sm">
				{{ value.active }}
			</div>
			<CollapsibleContent class="space-y-2">
				<div
					v-for="option in value.options"
					@click="select_variant(key, option)"
					:class="[
						'rounded-md border px-4 py-3 font-mono text-sm',
						option === value.active ? 'border-accent-foreground' : '',
					]">
					{{ option }}
				</div>
			</CollapsibleContent>
		</Collapsible>
		<div class="text-right mt-2">
			<span v-if="stock.k > 0 && stock.k < 10" class="text-sm text-amber-500">
				only {{ stock.k }} left
			</span>
			<span v-if="stock.k > 10" class="text-sm text-green-500"> available </span>
			<span v-if="stock.k === 0" class="text-sm text-destructive"> out of stock </span>
		</div>
	</div>
	<div class="pb-6">
		<div class="w-full m-auto flex items-center px-6">
			<Button
				class="rounded-full"
				variant="secondary"
				size="icon"
				@click="quantity_sub_one"
				:disabled="quantity < 2">
				<ArrowLeft class="size-6" />
			</Button>
			<div>
				<p class="text-[0.70rem] uppercase text-muted-foreground text-center">quantity</p>
				<Input
					v-model="quantity"
					:class="[
						'p-0 border-0 shadow-none focus-visible:border-none focus-visible:ring-0 text-center dark:bg-background h-auto text-7xl md:text-7xl font-bold',
						!quantity_valid ? 'text-destructive' : '',
					]"
					placeholder="#"
					minlenght="1"
					maxlength="2"
					@change="quantity_change" />
			</div>
			<Button
				class="rounded-full"
				variant="secondary"
				size="icon"
				@click="quantity_add_one"
				:disabled="!stock.check">
				<ArrowRight class="size-6" />
			</Button>
		</div>
		<Button :disabled="!stock.check" class="mt-3 w-full" @click="add_to_cart" size="lg">
			Add to cart
		</Button>
	</div>
</template>

<script setup lang="ts">
import { ArrowLeft, ArrowRight, ChevronsUpDown } from 'lucide-vue-next';
import { computed, reactive, ref, watch, type ComputedRef, type Reactive, type Ref } from 'vue';

import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/components/ui/collapsible';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import axios from 'axios';
import { order_storage } from '@/composables/cart';
import type { ProductVariantMap, ProductVariantMapItem } from '.';
import { currencyFormatter } from '@/composables/helpers';

interface Props {
	product: ProductData;
}

const { product }: Props = defineProps<Props>();

const item: Reactive<any> = reactive({
	product: product,
	plus: [],
	variants: new Map(),
});

const product_plus: Reactive<any> = reactive([]);
const product_variants: Reactive<ProductVariantMap> = reactive(new Map());

const quantity: Ref<number> = ref(1);

const multiplier: ComputedRef<number> = computed(() => {
	const { product } = item;

	return product.attributes.multiplier ? product.attributes.multiplier : 1;
});

const total: ComputedRef<string> = computed(() => {
	const p = quantity.value * product.attributes.multiplier * plus_price.value;

	return currencyFormatter.format(p);
});

const price: ComputedRef<string> = computed(() => {
	const p = product.attributes.multiplier * plus_price.value;

	return currencyFormatter.format(p);
});

const plus_price: ComputedRef<number> = computed(() => {
	return product_plus.reduce((m: number, n: any) => m + n.attributes.price, 0);
});

watch(
	() => product,
	(new_product): void => {
		Object.assign(product, new_product);
	},
	{
		deep: true,
	}
);

if (product.meta.hasVariants) {
	const api_product_variants: ComputedRef<string> = computed(() => {
		const q = '?sort=key,order';

		return `${product.links.self}/variants${q}`;
	});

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
						options: [a.value],
						default: false,
						open: true,
					});
				}
			});
		})
		.catch();
}
const product_variants_filter: ComputedRef<string> = computed(() => {
	let f: string = '?';

	product_variants.forEach((value: any, key: string) => {
		f += `filter[variants][${key}]=${value.active}&`;
	});

	return f === '?' ? '' : f;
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

const stock: ComputedRef<{ k: number; check: boolean }> = computed(() => {
	let check: boolean = false;
	let m: number[] = [];

	product_plus.forEach((v: any, k: number) => {
		m.push(Math.trunc(v.attributes.stock / multiplier.value));

		if (quantity.value * multiplier.value < v.attributes.stock + 1) check = true;
	});

	return { k: Math.min(...m), check: check };
});

const quantity_valid: ComputedRef<boolean> = computed(() => {
	return quantity.value > 0 && stock.value.check && Number.isInteger(Number(quantity.value));
});

function quantity_add_one() {
	quantity.value = Number(quantity.value) + 1;
}

function quantity_sub_one() {
	quantity.value = Number(quantity.value) - 1;
}

function quantity_change(e: Event) {
	e.preventDefault();

	if (quantity.value < 1 || !stock.value.check) {
		quantity.value = 1;
	}
}

function select_variant(key: string, value: string): void {
	const variant = product_variants.get(key);

	if (!variant) return;

	variant.active = value;
	// variant.open = false;
}

function add_to_cart() {
	const active_variants = [...product_variants].map(([a, b]) => {
		return b.active;
	});

	order_storage.add_order_detail({
		plus: [...product_plus],
		product: { ...product },
		quantity: quantity.value,
		variants: active_variants,
	});
}
</script>

<style></style>
