<template>
	<div v-if="addresses.length" class="flex flex-col space-y-6">
		<div
			class="border-b p-3 flex justify-between items-center cursor-pointer"
			v-for="address in addresses"
			@click="select(address.id)">
			<div>
				<p>{{ address.line_1 }}</p>
				<p>{{ address.line_2 }}</p>
				<p>
					{{ `${address.state}, ${address.city},${address.country}` }}
				</p>
			</div>
			<span v-if="address.selected" class="pl-4">
				<Check />
			</span>
		</div>
	</div>
	<div v-if="!addresses.length" class="flex flex-col items-center space-y-6">
		<p>No stored addresses, please create a new one.</p>
	</div>
</template>

<script setup lang="ts">
import { Check } from 'lucide-vue-next';

interface Props {
	addresses: any[];
}

interface Emits {
	(e: 'address-selected', id: string): void;
}

const { addresses }: Props = defineProps<Props>();

const emit: Emits = defineEmits<Emits>();

const select = (id: string) => emit('address-selected', id);
</script>

<style scoped></style>
