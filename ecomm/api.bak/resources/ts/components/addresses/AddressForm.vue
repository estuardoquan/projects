<template>
	<form @submit.prevent="store_address" class="space-y-6">
		<div class="grid gap-2">
			<Label for="address_line_1">Line 1</Label>
			<Input
				id="address_line_1"
				ref="line_1"
				v-model="form.line_1"
				type="text"
				class="mt-1 block w-full"
				autocomplete=""
				placeholder="Address line 1" />
			<InputError :message="form.errors.line_1" />
		</div>

		<div class="grid gap-2">
			<Label for="address_line_2">Line 2</Label>
			<Input
				id="address_line_2"
				ref="line_2"
				v-model="form.line_2"
				type="text"
				class="mt-1 block w-full"
				autocomplete=""
				placeholder="Address line 2" />
			<InputError :message="form.errors.line_2" />
		</div>

		<div class="grid gap-2">
			<Label for="address_state">State</Label>
			<Input
				id="address_state"
				ref="state"
				v-model="form.state"
				type="text"
				class="mt-1 block w-full"
				autocomplete=""
				placeholder="State" />
			<InputError :message="form.errors.state" />
		</div>

		<div class="grid gap-2">
			<Label for="address_city">City</Label>
			<Input
				id="address_city"
				ref="city"
				v-model="form.city"
				type="text"
				class="mt-1 block w-full"
				autocomplete=""
				placeholder="City" />
			<InputError :message="form.errors.city" />
		</div>

		<div class="grid gap-2">
			<Label for="address_country">Country</Label>
			<Input
				id="address_country"
				ref="country"
				v-model="form.country"
				type="text"
				class="mt-1 block w-full"
				autocomplete=""
				placeholder="Country" />
			<InputError :message="form.errors.country" />
		</div>

		<div class="flex items-center gap-4 justify-end">
			<Button
				class="xl:w-1/4"
				variant="destructive"
				:disabled="form.processing"
				@click="cancel_form">
				Cancel
			</Button>
			<Button class="xl:w-1/4" :disabled="form.processing"> Save Address </Button>

			<Transition
				enter-active-class="transition ease-in-out"
				enter-from-class="opacity-0"
				leave-active-class="transition ease-in-out"
				leave-to-class="opacity-0">
				<p v-show="form.recentlySuccessful" class="text-sm text-neutral-600">Saved.</p>
			</Transition>
		</div>
	</form>
</template>

<script setup lang="ts">
import InputError from '@/ts/components/InputError.vue';
import { useTemplateRef, watch, type Ref } from 'vue';

import { Button } from '@/ts/components/ui/button';
import { Input } from '@/ts/components/ui/input';
import { Label } from '@/ts/components/ui/label';
import { useForm } from '@inertiajs/vue3';

interface Props {
	place?: any;
	submit_url: string;
}

interface Emits {
	(e: 'cancel-form'): void;
}

const emit: Emits = defineEmits<Emits>();

const line_1: Ref<HTMLInputElement | null> = useTemplateRef<HTMLInputElement | null>('line_1');
const line_2: Ref<HTMLInputElement | null> = useTemplateRef<HTMLInputElement | null>('line_2');
const state: Ref<HTMLInputElement | null> = useTemplateRef<HTMLInputElement | null>('state');
const city: Ref<HTMLInputElement | null> = useTemplateRef<HTMLInputElement | null>('city');
const country: Ref<HTMLInputElement | null> = useTemplateRef<HTMLInputElement | null>('country');

const form = useForm({
	line_1: '',
	line_2: '',
	state: '',
	city: '',
	postcode: '',
	country: '',
});

const { place, submit_url }: Props = defineProps<Props>();

const store_address = () => {
	form.post(submit_url, {
		preserveScroll: true,
		preserveState: true,
		onSuccess: () => {
			form.reset();
			emit('cancel-form');
		},
		onError: (errors: any) => {
			console.log(errors);
		},
	});
};

function cancel_form(e: Event): void {
	e.preventDefault();

	emit('cancel-form');
}

watch(
	() => place,
	(p) => {
		if (!p) return;

		for (const component of p.place.addressComponents) {
			const type = component.types[0];

			switch (type) {
				case undefined: {
					form.line_1 = `${component.longText}`;
					break;
				}

				case 'premise': {
					form.line_1 = `${component.longText} ${form.line_1}`;
					break;
				}

				case 'route': {
					form.line_1 = `${component.shortText} ${form.line_1}`;
					break;
				}

				case 'street_number': {
					form.line_1 = `${component.shortText}`;
					break;
				}

				case 'sublocality_level_1': {
					form.line_1 = `${form.line_1} ${component.shortText}`;
					break;
				}

				// case "postal_code": {
				//     form.postcode = `${component.long_name}${form.postcode}`;
				//     break;
				// }

				// case "postal_code_suffix": {
				//     form.postcode = `${form.postcode}-${component.long_name}`;
				//     break;
				// }

				case 'locality':
					form.city = component.longText;
					break;

				case 'administrative_area_level_1': {
					form.state = `${component.shortText}, ${form.state}`;
					break;
				}

				case 'administrative_area_level_2': {
					form.state += component.shortText;
					break;
				}

				case 'country':
					form.country = component.longText;
					break;
			}
		}
	},
	{ immediate: true }
);
</script>

<style scoped></style>
