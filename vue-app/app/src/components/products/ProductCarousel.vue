<template>
	<Carousel class="relative" @init-api="(val) => (emblaMainApi = val)">
		<CarouselContent>
			<CarouselItem v-for="file in files">
				<div class="p-1">
					<Card class="p-0 bg-white">
						<CardContent class="p-0">
							<img
								class="aspect-square w-full object-scale-down scale-75"
								:src="file.attributes.path"
								alt="" />
						</CardContent>
					</Card>
				</div>
			</CarouselItem>
		</CarouselContent>
		<!-- <CarouselPrevious /> -->
		<!-- <CarouselNext /> -->
	</Carousel>

	<Carousel
		class="relative w-full max-w-3xl m-auto"
		@init-api="(val) => (emblaThumbnailApi = val)">
		<CarouselContent class="flex ml-0">
			<CarouselItem
				v-for="(file, index) in files"
				:key="index"
				class="p-1 basis-1/4 cursor-pointer"
				@click="onThumbClick(index)">
				<div :class="['', index === selectedIndex ? '' : 'opacity-50']">
					<Card class="p-0 bg-white aspect-square">
						<CardContent class="p-0">
							<img
								class="aspect-square w-full object-scale-down scale-75"
								:src="file.attributes.path"
								alt="" />
						</CardContent>
					</Card>
				</div>
			</CarouselItem>
		</CarouselContent>
	</Carousel>
</template>

<script setup lang="ts">
import { ref, watch, type Ref } from 'vue';

import { Card, CardContent } from '@/components/ui/card';
import {
	Carousel,
	CarouselContent,
	CarouselItem,
	// CarouselPrevious,
	// CarouselNext,
	type CarouselApi,
} from '@/components/ui/carousel';

interface Props {
	files: FileData[];
}
const { files }: Props = defineProps<Props>();

const emblaMainApi: Ref<CarouselApi> = ref();
const emblaThumbnailApi: Ref<CarouselApi> = ref();
const selectedIndex: Ref<number> = ref(0);

function onSelect() {
	if (!emblaMainApi.value || !emblaThumbnailApi.value) return;
	selectedIndex.value = emblaMainApi.value.selectedScrollSnap();
	emblaThumbnailApi.value.scrollTo(emblaMainApi.value.selectedScrollSnap());
}

function onThumbClick(index: number) {
	if (!emblaMainApi.value || !emblaThumbnailApi.value) return;
	emblaMainApi.value.scrollTo(index);
}

watch(
	emblaMainApi,
	(emblaMainApi) => {
		if (!emblaMainApi) return;

		onSelect();
		emblaMainApi.on('select', onSelect);
		emblaMainApi.on('reInit', onSelect);
	},
	{
		once: true,
	}
);
</script>

<style></style>
