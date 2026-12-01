<template>
	<main ref="container" class="w-full">
		<slot />
	</main>
</template>

<script setup lang="ts">
import { computed, reactive, useTemplateRef, watch, type ComputedRef, type Reactive, type Ref } from 'vue';

// interface Props {
// 	readonly navbar_height: number;
// 	readonly container_scroll: boolean;
// }

// interface Emits {
// 	(e: 'update_container_scroll', value: boolean): void;
// }

// interface Scroll {
// 	active: ComputedRef<boolean>;
// 	unset: ComputedRef<boolean>;
// }

// const { navbar_height, container_scroll }: Props = defineProps<Props>();

// const container: Ref<HTMLElement | null> = useTemplateRef('container');

// const emit: Emits = defineEmits(['update_container_scroll']);

// const scroll: Reactive<Scroll> = reactive({
// 	active: computed(() => {
// 		return window.scrollY < navbar_height && container_scroll;
// 	}),
// 	unset: computed(() => {
// 		return window.scrollY >= navbar_height && !container_scroll;
// 	}),
// });

// watch(
// 	(): number => navbar_height,
// 	(value: number): void => {
// 		const main_el: HTMLElement | null = container.value;

// 		if (main_el === null) return;

// 		main_el.style.top = `${value}px`;
// 	}
// );

// function on_scroll(): void {
// 	if (scroll.active) {
// 		emit('update_container_scroll', false);
// 	}

// 	if (scroll.unset) {
// 		emit('update_container_scroll', true);
// 	}
// }
</script>

<style lang="css"></style>
