<template>
	<div class="p-6">
		<div class="flex">
			<Slider v-model="x" :max="100" :step="1" @update:model-value="update_x" @dblclick="reset_x" />
			<div class="pl-2">
				<Button variant="outline" @click="reset_x">
					<RotateCcw />
				</Button>
			</div>
		</div>
		<div class="py-2 flex justify-between">
			<MoveHorizontal />
			<span class="px-3">{{ x[0] }}</span>
		</div>
		<div class="flex">
			<Slider v-model="y" :max="100" :step="1" @update:model-value="update_y" @dblclick="reset_y" />
			<div class="pl-2">
				<Button variant="outline" @click="reset_y">
					<RotateCcw />
				</Button>
			</div>
		</div>
		<div class="py-2 flex justify-between">
			<MoveVertical />
			<span class="px-3">{{ y[0] }}</span>
		</div>
	</div>
</template>
<script setup lang="ts">
import { inject, onMounted, ref, watch, type ComputedRef, type Ref } from 'vue';
import { MoveHorizontal, MoveVertical, RotateCcw } from 'lucide-vue-next';

import type { SelectedFile } from '@/composables/uploads';

import { Button } from '@/components/ui/button';
import { Slider } from '@/components/ui/slider';

const x: Ref<number[]> = ref([]);
const y: Ref<number[]> = ref([]);

const selected_file: ComputedRef<SelectedFile> | undefined = inject('selected_file');

onMounted((): void => {
	if (selected_file === undefined) return;

	watch(
		selected_file,
		(file) => {
			x.value = [file.object_position.x];
			y.value = [file.object_position.y];
		},
		{
			immediate: true,
		}
	);
});

function update_x(value: number[] | undefined): void {
	if (value === undefined || selected_file === undefined) return;

	const image_x: number = value[0];

	selected_file.value.object_position.x = image_x;
}

function update_y(value: number[] | undefined): void {
	if (value === undefined || selected_file === undefined) return;

	const image_y: number = value[0];

	selected_file.value.object_position.y = image_y;
}

function reset_x(): void {
	x.value = [50];

	update_x(x.value);
}

function reset_y(): void {
	y.value = [50];

	update_y(y.value);
}
</script>
<style></style>
