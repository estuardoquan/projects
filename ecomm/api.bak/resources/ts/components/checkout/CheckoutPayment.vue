<template>
	<div class="space-y-6">
		<PaymentPreview :card="form" />
		<div class="grid gap-4">
			<Label for="cardholder">Cardholder Name</Label>
			<Input
				id="cardholder"
				ref="cardholder"
				type="text"
				class="mt-1 block w-full"
				v-model="form.cardHolder"
				autocomplete=""
				placeholder="John Doe" />
			<InputError :message="form.errors.cardHolder" />
		</div>
		<div class="flex justify-between gap-4">
			<div class="grid gap-4 w-5/6">
				<Label for="card-number">Card Number</Label>
				<Input
					id="card-number"
					ref="card-number"
					@keydown="handle_card_number_keydown"
					type="text"
					class="mt-1 block w-full"
					v-model="form.number"
					autocomplete=""
					placeholder="1234 5678 9012 3456" />
				<InputError :message="form.errors.number" />
			</div>
			<div class="grid gap-4 w-1/6">
				<Label for="card-cvv">CVV</Label>
				<Input
					id="card-cvv"
					ref="card-cvv"
					@keydown="handle_card_cvv_keydown"
					type="text"
					class="mt-1 block w-full"
					v-model="form.cvv"
					autocomplete=""
					placeholder="123" />
				<InputError :message="form.errors.cvv" />
			</div>
		</div>
		<div class="flex gap-4 justify-end">
			<div class="grid gap-4 w-1/6">
				<Label for="card-expiry-month">Month</Label>
				<Select v-model="form.expirationMonth">
					<SelectTrigger class="w-full">
						<SelectValue placeholder="MM" />
					</SelectTrigger>
					<SelectContent>
						<SelectGroup>
							<!-- <SelectLabel>Months</SelectLabel> -->
							<SelectItem
								v-for="(_, i) in 12"
								:value="(i + 1).toString()"
								:disabled="i < month && form.expirationYear === year.toString()">
								{{ i + 1 }}
							</SelectItem>
						</SelectGroup>
					</SelectContent>
				</Select>
				<InputError :message="form.errors.expirationMonth" />
			</div>
			<div class="grid gap-4 w-1/6">
				<Label for="card-expiry-year">Year</Label>
				<Select v-model="form.expirationYear">
					<SelectTrigger class="w-full">
						<SelectValue placeholder="YYYY" />
					</SelectTrigger>
					<SelectContent>
						<SelectGroup>
							<!-- <SelectLabel>Months</SelectLabel> -->
							<SelectItem
								v-for="(_, i) in 20"
								:value="(year + i).toString()"
								:disabled="
									Number(form.expirationMonth) < month && year + i === year
								">
								{{ year + i }}
							</SelectItem>
						</SelectGroup>
					</SelectContent>
				</Select>
				<InputError :message="form.errors.expirationYear" />
			</div>
		</div>
		<Button class="w-full" @click="handle_payment_method">Next</Button>
		<!-- <InputError :message="form.errors.api" /> -->
	</div>
</template>

<script setup lang="ts">
import { computed } from 'vue';

import { Input } from '@/ts/components/ui/input';
import Label from '@/ts/components/ui/label/Label.vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { Button } from '@/ts/components/ui/button';
import {
	Select,
	SelectContent,
	SelectGroup,
	SelectItem,
	// SelectLabel,
	SelectTrigger,
	SelectValue,
} from '@/ts/components/ui/select';
import PaymentPreview from './PaymentPreview.vue';
import InputError from '../InputError.vue';

interface Emits {
	(e: 'card-stored'): void;
}

const emit: Emits = defineEmits<Emits>();

const page = usePage();

const form = useForm({
	number: '',
	expirationMonth: '',
	expirationYear: '',
	cvv: '',
	cardHolder: '',
});

const date = new Date();
const month = computed(() => {
	return date.getMonth();
});

const year = computed(() => {
	return date.getFullYear();
});

async function handle_payment_method() {
	const { id }: any = page.props.order_data;

	form.patch(`${id}/payment`, {
		preserveScroll: true,
		preserveState: true,
		onSuccess: () => {
			form.reset();
			emit('card-stored');
		},
		onError: (errors: any) => {
			console.log(errors);
		},
	});
}

function handle_keydown(k: string) {
	const a = [
		'Control',
		'Backspace',
		'Tab',
		'Enter',
		'ArrowLeft',
		'ArrowUp',
		'ArrowRight',
		'ArrowDown',
		'v',
	];
	const r = new RegExp(/^[0-9]$/);

	return Number(a.includes(k)) ^ (Number(r.test(k)) << 1);
}

function handle_card_number_keydown(e: KeyboardEvent) {
	const k = handle_keydown(e.key);

	const check_k = k === 2 && form.number.length > 15;
	const check = check_k || !k || e.shiftKey || e.altKey || e.metaKey;
	// || e.ctrlKey;

	if (check) e.preventDefault();
}

function handle_card_cvv_keydown(e: KeyboardEvent) {
	const k = handle_keydown(e.key);

	const check_k = k === 2 && form.cvv.length > 2;
	const check = check_k || !k || e.shiftKey || e.altKey || e.metaKey;
	// || e.ctrlKey;

	if (check) e.preventDefault();
}
</script>

<style scoped></style>
