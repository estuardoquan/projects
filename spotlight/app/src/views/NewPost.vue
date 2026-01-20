<template>
	<div v-if="selected_files.length" class="pb-2">
		<div class="pb-3 border-b border-dashed border-b-accent-foreground flex justify-between">
			<Button
				v-if="!editing"
				class="w-49/100 bg-accent text-accent-foreground hover:text-accent"
				@click="toggle_editing">
				Edit
			</Button>
			<Button v-if="!editing" class="w-49/100" @click="create_post">Share</Button>
			<Button v-if="editing" class="w-full" @click="toggle_editing">Done</Button>
		</div>
		<div class="pt-2 flex justify-center">
			<Carousel class="relative w-full" @init-api="set_api">
				<CarouselContent>
					<CarouselItem v-for="file in selected_files" class="bg-accent aspect-square">
						<img
							v-if="file.file.type.match(/image/)"
							:src="file.url"
							alt=""
							:class="['size-full', file.object_fit]"
							:style="`object-position: ${file.object_position.x}% ${file.object_position.y}%;`" />

						<video
							v-if="file.file.type.match(/video/)"
							:src="file.url"
							:class="['size-full', file.object_fit]"
							:style="`object-position: ${file.object_position.x}% ${file.object_position.y}%;`"
							@click="play_video"
							autoplay />
					</CarouselItem>
				</CarouselContent>
			</Carousel>
		</div>
		<div class="py-2 text-center text-sm text-muted-foreground">
			<span> {{ carousel_current }} / {{ carousel_count }} </span>
		</div>
		<p v-if="!editing" class="w-full p-2 border-y border-dashed border-y-accent-foreground">Add caption...</p>
		<div v-if="editing">
			<EditFileNavigation />
			<RouterView />
		</div>
	</div>
	<div v-if="!editing" class="pb-2">
		<InputFile />
	</div>
</template>
<script setup lang="ts">
import { computed, provide, ref, useTemplateRef, watch, type ComputedRef, type Ref } from 'vue';

import { selected_files, type SelectedFile } from '@/states/uploads';

import { InputFile, EditFileNavigation } from '@/components/data-form';

import { Button } from '@/components/ui/button';
import { Carousel, CarouselContent, CarouselItem, type CarouselApi } from '@/components/ui/carousel';

const carousel_api: Ref<CarouselApi> = ref();
const carousel_count: Ref<number> = ref(0);
const carousel_current: Ref<number> = ref(0);

const editing: Ref<boolean> = ref(false);

const selected_file: ComputedRef<SelectedFile> = computed(() => {
	const i: number = carousel_current.value - 1;

	return selected_files[i];
});

provide<ComputedRef<SelectedFile>>('selected_file', selected_file);

function play_video(e: MouseEvent) {
	const t = e.target as HTMLVideoElement;
	if (t.paused) {
		t.play();
	} else {
		t.pause();
	}
}

function set_api(value: CarouselApi): void {
	carousel_api.value = value;
}

function create_post(e: Event): void {
	e.preventDefault;
}

function toggle_editing(e: Event): void {
	e.preventDefault;

	editing.value = !editing.value;
}

watch(
	carousel_api,
	(api: CarouselApi): void => {
		if (!api) return;

		carousel_count.value = api.scrollSnapList().length;
		carousel_current.value = api.selectedScrollSnap() + 1;

		api.on('select', () => {
			carousel_current.value = api.selectedScrollSnap() + 1;
		});

		api.on('slidesChanged', () => {
			carousel_count.value = api.scrollSnapList().length;
			api.scrollTo(carousel_count.value);
		});
	},
	{
		once: true,
	}
);
</script>
<style></style>
