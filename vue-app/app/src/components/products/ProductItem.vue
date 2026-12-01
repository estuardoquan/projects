<template>
	<Suspense>
		<template #default>
			<div class="px-3 gap-3 flex flex-col lg:flex-row lg:w-full">
				<div class="lg:w-1/2 2xl:w-3/5 xl:max-w-xl">
					<ProductCarousel :files="product_files" />
				</div>
				<div class="flex flex-col justify-between lg:w-1/2 2xl:w-2/5 xl:max-w-xl">
					<ProductAside v-if="product" :product="product" />
				</div>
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
import axios from 'axios';
import { reactive, ref, watch, type Reactive, type Ref } from 'vue';
import { ProductAside, ProductCarousel } from '@/components/products';
import Loading from '@/components/Loading.vue';

interface Props {
	url: string;
}

const { url }: Props = defineProps<Props>();

const product: Ref<ProductData | null> = ref(null);
const product_files: Reactive<FileData[]> = reactive([]);
const breadcrumbs = ref(null);

watch(
	() => url,
	async (url) => {
		try {
			const res: ProductResource = await axios.get(url);

			product.value = res.data.data;

			if (!res.data.included) return;

			const files: FileData[] = res.data.included.filter((e): e is FileData => {
				return e.type === 'files';
			});

			const category: CategoryData[] = res.data.included.filter((e): e is CategoryData => {
				return e.type === 'categories';
			});

			const subcategory: SubcategoryData[] = res.data.included.filter(
				(e): e is SubcategoryData => {
					return e.type === 'subcategories';
				}
			);

			product_files.push(...files);
		} catch (error) {}
	},
	{
		immediate: true,
	}
);
</script>

<style></style>
