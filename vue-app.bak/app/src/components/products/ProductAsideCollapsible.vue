<template>
	<Collapsible
		v-for="[key, value] of entries"
		v-model:open="value.open"
		class="w-full space-y-2">
		<div class="flex items-center justify-between pl-2 mt-3">
			<h4 class="text-xs font-semibold">
				{{ key }}
			</h4>
			<CollapsibleTrigger as-child>
				<Button variant="ghost" size="icon" class="p-0">
					<ChevronsUpDown class="size-3" />
					<span class="sr-only">Toggle</span>
				</Button>
			</CollapsibleTrigger>
		</div>
		<div v-if="!value.open" class="rounded-md border px-4 py-3 font-mono text-sm">
			{{ value.active }}
		</div>
		<CollapsibleContent class="space-y-2">
			<div
				v-for="option in value.options"
				@click="emit('change', key, option)"
				:class="[
					'rounded-md border px-4 py-3 font-mono text-sm',
					option === value.active ? 'border-accent-foreground' : '',
				]">
				{{ option }}
			</div>
		</CollapsibleContent>
	</Collapsible>
</template>
<script setup lang="ts">
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/components/ui/collapsible';
import { ChevronsUpDown } from 'lucide-vue-next';
import { Button } from '../ui/button';

interface Props {
	entries: IterableIterator<
		[
			string,
			{
				active: string;
				default: boolean;
				open: boolean;
				options: string[];
			},
		]
	>;
}

interface Emits {
	(e: 'change', k: string, v: string): void;
}

const { entries }: Props = defineProps<Props>();
const emit = defineEmits<Emits>();
</script>
