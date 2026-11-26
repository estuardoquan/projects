<template>
	<div class="flex justify-start">
		<div class="w-1/2 p-6">
			<Button :disabled="image_fit === 'object-cover'" class="w-full" @click="toggle_fit">
				<Expand />
			</Button>
		</div>
		<div class="w-1/2 p-6">
			<Button :disabled="image_fit === 'object-contain'" class="w-full" @click="toggle_fit">
				<Shrink />
			</Button>
		</div>
	</div>
</template>
<script setup lang="ts">
import { Expand, Shrink } from 'lucide-vue-next';
import { inject, onMounted, ref, watch, type ComputedRef } from 'vue';

import type { SelectedFile } from '@/composables/uploads';
import { Button } from '@/components/ui/button';

const selected_file: ComputedRef<SelectedFile> | undefined = inject('selected_file');

const image_fit = ref('');

onMounted(() => {
	if (selected_file === undefined) return;

	watch(
		selected_file,
		(file) => {
			image_fit.value = file.object_fit;
		},
		{
			immediate: true,
		}
	);
});

function toggle_fit(): void {
	if (selected_file === undefined) return;

	switch (selected_file.value.object_fit) {
		case 'object-cover':
			selected_file.value.object_fit = 'object-contain';

			break;
		case 'object-contain':
			selected_file.value.object_fit = 'object-cover';
			break;
	}

	image_fit.value = selected_file.value.object_fit;
}
</script>
<style></style>
