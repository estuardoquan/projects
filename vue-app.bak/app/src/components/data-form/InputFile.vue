<template>
	<Label for="input-file" :class="input_file_label_class()">
		<Plus />
		<span> Add new file </span>
	</Label>
	<input hidden multiple id="input-file" type="file" ref="input_file" @input="upload_file" />
</template>
<script setup lang="ts">
import { cva } from 'class-variance-authority';
import { Plus } from 'lucide-vue-next';
import { computed, useTemplateRef, type Ref } from 'vue';

import {
	selected_files,
	type FileObjectFit,
	type FileObjectPosition,
} from '@/composables/uploads';

import Label from '@/components/ui/label/Label.vue';
import axios from 'axios';
import { env } from '@/composables/env';

interface Emits {
	(e: 'update_uploaded_images', value: string): void;
}

const emit: Emits = defineEmits(['update_uploaded_images']);

const input_file_label_class = cva(
	'p-2 justify-center rounded-full bg-accent hover:text-accent hover:bg-accent-foreground'
);

const input_file: Ref<HTMLInputElement | null> = useTemplateRef('input_file');

function upload_file(e: Event): void {
	e.preventDefault();

	console.log('new file');

	const input_el: HTMLInputElement | null = input_file.value;

	if (input_el === null) return;

	const files: FileList | null = input_el.files;

	if (files === null || files.length === 0) return;

	for (let i = 0; i < files.length; i++) {
		const file: File = files[i];
		const url: string = URL.createObjectURL(file);
		const object_fit: FileObjectFit = 'object-cover';
		const object_position: FileObjectPosition = {
			x: 50,
			y: 50,
		};

		selected_files.push({
			file,
			url,
			object_fit,
			object_position,
		});
	}

	// const data: FormData = new FormData();
	// data.append('attachment', files[i]);

	// axios
	// 	.post(`${env.backend_url}/api/upload/file`, data, {
	// 		headers: {
	// 			'Content-Type': 'multipart/form-data',
	// 		},
	// 	})
	// 	.then((res) => {
	// 		const data = res.data.data;

	// 		console.log(data);
	// 	})
	// 	.catch((err) => {
	// 		console.log(err);
	// 	});
}
</script>
<style scoped></style>
