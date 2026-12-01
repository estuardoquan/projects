<template>
	<div
		:class="[
			'p-1 w-full',
			display_list ? 'border-b xl:w-1/2' : 'sm:w-1/2 md:w-1/3 xl:w-1/4 2xl:w-1/5',
		]"
		v-for="product in products"
		:key="product.id">
		<ProductListItem :product="product" :display_list="display_list" />
	</div>
</template>

<script setup lang="ts">
import { ProductListItem } from '.';

interface Props {
	products: ProductData[];
	display_list: boolean;
}

const { products, display_list }: Props = defineProps<Props>();
</script>

<style></style>
