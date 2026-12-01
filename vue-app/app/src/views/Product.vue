<template>
	<Suspense>
		<template #default>
			<div>
				<ProductItem :url="url" />
			</div>
		</template>
		<template #fallback>
			<Loading
				class="absolute top-0 w-full flex flex-col items-center justify-center h-screen"
				:size="30"
				:colors="[{ offset: '100%', value: '#ffffff' }]" />
		</template>
	</Suspense>
</template>

<script setup lang="ts">
import { ProductItem } from '@/components/products';
import Loading from '@/components/Loading.vue';
import { useRoute, type RouteLocation } from 'vue-router';
import { computed, type ComputedRef } from 'vue';
import { env } from '@/composables/env';

const route: RouteLocation = useRoute();

const url: ComputedRef<string> = computed(() => {
	return `${env.backend_url}/api/v1/shop/products/${route.params.id}?include=files,category,subcategory`;
});

// type OptionalProduct = Partial<ProductData>;

// const product: Reactive<OptionalProduct> = reactive({});

// watch(
// 	api_url,
// 	(new_url: string) => {
// 		axios
// 			.get(new_url)
// 			.then((res: ProductResponse): void => {
// 				Object.assign(product, res.data.data);
// 			})
// 			.catch((err: any): void => {
// 				console.log(err);
// 			});
// 	},
// 	{ immediate: true }
// );
</script>

<style></style>
