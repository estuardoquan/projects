<template>
	<CheckoutStepper
		:steps
		:current_step
		:flag
		@current_step_updated="(v) => (current_step = v)" />
	<div class="p-3">
		<AddressContainer
			class="md:w-2/3 2xl:w-1/2 m-auto"
			:address_form="`/checkout/${order_data.id}/address`"
			v-if="current_step === 0"
			:addresses="user_addresses"
			@selected-address="next"
			:error="undefined" />
		<CheckoutPayment
			class="md:w-1/2 2xl:w-1/3 m-auto"
			v-if="current_step === 1"
			@card-stored="next" />
		<CheckoutSummary
			class="md:w-2/3 2xl:w-1/3 m-auto"
			v-if="current_step === 2"
			@stepback="({ step }) => (current_step = step)"
			:selected />
	</div>
</template>

<script setup lang="ts">
import { BookUser, CreditCard, ShoppingBag } from 'lucide-vue-next';
import { computed, reactive, ref, watch, type Ref } from 'vue';

import AddressContainer from '@/ts/components/addresses/AddressContainer.vue';
import CheckoutStepper from '@/ts/components/checkout/CheckoutStepper.vue';
import CheckoutPayment from '@/ts/components/checkout/CheckoutPayment.vue';
import CheckoutSummary from '@/ts/components/checkout/CheckoutSummary.vue';
import { usePage } from '@inertiajs/vue3';

const flag = computed(() => {
	return Object.values(selected).reduce((m, n, i) => m ^ (Number(!!n) << i), 0);
});

const current_step = ref(0);

const selected = reactive({
	address: null,
	payment: null,
});

const page = usePage();

const { order_data, addresses, payment_method }: any = page.props;

const user_addresses = reactive([...addresses]);

watch(
	() => page.props.payment_method,
	(v: any) => (selected.payment = v),
	{ immediate: true }
);

watch(
	() => page.props.selected_address,
	(v: any) => (selected.address = v),
	{ immediate: true }
);

watch(
	() => page.props.addresses,
	(v: any) => {
		if (user_addresses.length) user_addresses.length = 0;

		user_addresses.push(...v);
	},
	{
		immediate: true,
	}
);

const steps = [
	{
		title: 'Address',
		icon: BookUser,
		description: 'Add address information',
	},
	{
		title: 'Payment',
		icon: CreditCard,
		description: 'Add payment information',
	},
	{
		title: 'Checkout',
		icon: ShoppingBag,
		description: 'Confirm your order',
	},
];

const next = () => current_step.value++;
</script>

<style scoped></style>
