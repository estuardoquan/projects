<script setup lang="ts">
interface Props {
	tabs: any;
}

interface Emits {
	(e: 'select_tab', t: number): void;
}

const { tabs }: Props = defineProps<Props>();

const emit: Emits = defineEmits<Emits>();

function select_tab(t: number) {
	emit('select_tab', t);
}
</script>

<template>
	<div class="flex justify-center">
		<div class="inline-flex gap-1 rounded-lg bg-neutral-100 p-1 dark:bg-neutral-800">
			<button
				v-for="(tab, i) in tabs"
				:disabled="tab.disabled"
				@click="select_tab(i)"
				:class="[
					'flex items-center rounded-md px-3.5 py-1.5 transition-colors',
					tab.selected
						? 'bg-white shadow-xs dark:bg-neutral-700 dark:text-neutral-100'
						: 'text-neutral-500 hover:bg-neutral-200/60 hover:text-black dark:text-neutral-400 dark:hover:bg-neutral-700/60',
				]">
				<component v-if="tab.icon" :is="tab.icon" class="-ml-1 h-4 w-4" />
				<span class="ml-1.5 text-sm">{{ tab.label }}</span>
			</button>
		</div>
	</div>
</template>
