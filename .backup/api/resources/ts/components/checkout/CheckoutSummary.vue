<template>
	<div class="space-y-6">
		<p>Please check details below before submitting payment</p>
		<Separator />

		<div class="space-y-3">
			<p class="font-bold">Address:</p>
			<div v-if="selected.address" class="text-sm text-muted-foreground">
				<p>{{ selected.address.line_1 }}</p>
				<p>{{ selected.address.line_2 }}</p>
				<p>
					{{
						`${selected.address.state}, ${selected.address.city},${selected.address.country}`
					}}
				</p>
			</div>
			<div v-else>
				<p class="text-sm text-destructive">Please add an address</p>
			</div>
		</div>
		<div class="space-y-3">
			<p class="font-bold">Payment:</p>
			<div
				v-if="selected.payment"
				class="text-sm text-muted-foreground flex justify-between items-end">
				<div>
					<p>{{ selected.payment.cardHolder }}</p>
					<p>{{ selected.payment.safe_number }}</p>
					<p>
						{{ selected.payment.valid }}
					</p>
				</div>
				<div>
					<p>{{ selected.payment.bin.brand }}</p>
					<p>{{ selected.payment.bin.issuerName }}</p>
					<p>{{ selected.payment.bin.countryCode }}</p>
				</div>
			</div>
			<div v-else>
				<p class="text-sm text-destructive">Please add a payment method</p>
			</div>
			<Separator />
		</div>
		<div class="space-y-6">
			<p>
				<span class="font-bold"> Order ID: </span>
				<span class="text-muted-foreground">{{ order_data.id }}</span>
			</p>
			<p>
				<span class="font-bold"> Created: </span>
				<span class="text-muted-foreground">
					{{ order_data.created_at }}
				</span>
			</p>
			<p>
				<span class="font-bold"> Total: </span>
				<span class="text-muted-foreground">
					{{ currencyFormatter.format(order_total) }}
				</span>
			</p>
			<Separator />
			<div v-for="detail in order_data.order_details">
				<p>
					{{ detail.product.name }}
				</p>
				<div
					class="xl:flex xl:justify-between xl:items-end border-b p-6"
					v-for="plu in detail.plus">
					<div class="text-sm text-muted-foreground">
						<p>sku: {{ plu.sku }}</p>
						<p>slug: {{ plu.slug }}</p>
					</div>
					<p>
						<span class="text-muted-foreground text-sm">
							x{{ detail.product.multiplier * detail.quantity }}
						</span>
						{{
							currencyFormatter.format(
								detail.plus.reduce((m: any, n: any) => m + n.price, 0) *
									detail.quantity *
									detail.product.multiplier
							)
						}}
					</p>
				</div>
			</div>
			<Button class="w-full my-3" @click="submit_checkout" :disabled> Submit </Button>
			<p v-if="auth3ds_error" class="text-destructive">{{ auth3ds_error }}</p>
			<div class="hidden" ref="iframe"></div>
		</div>
	</div>
</template>

<script setup lang="ts">
import { currencyFormatter } from '@/ts/composables/helpers';
import { useForm, usePage } from '@inertiajs/vue3';
import { computed, reactive, ref, useTemplateRef, watch } from 'vue';
import { Separator } from '../ui/separator';
import { Button } from '../ui/button';

interface Props {
	selected: {
		address: any;
		payment: any;
	};
}

interface Emits {
	(e: 'stepback', v: { errors?: any; step: any }): void;
}

const { selected }: Props = defineProps<Props>();

const page = usePage();

const { order_data, order_total }: any = page.props;

const form = useForm({
	authentication_id: null,
});

const disabled = computed(() => {
	return !selected ? true : Object.values(selected).reduce((m, n) => m || !n, false);
});

const emit: Emits = defineEmits<Emits>();

const iframe = useTemplateRef('iframe');

const auth3ds_error = ref('');

watch(() => page.props.auth3ds, handle_auth3ds_iframe);

function submit_checkout() {
	form.patch(`/checkout/${order_data.id}/approve`, {
		preserveScroll: true,
		preserveState: true,
		onSuccess: () => form.reset(),
		onError: (errors: any) => {
			// if (errors.address_id) emit('stepback', { errors: errors, step: 0 });
			// if (errors.payment_id) emit('stepback', { errors: errors, step: 1 });
		},
	});
}

function handle_auth3ds_iframe(v: any) {
	if (!iframe.value) return;

	const iframe_classes = [
		'justify-center',
		'absolute',
		'h-lvh',
		'w-lvw',
		'bg-black/90',
		'top-0',
		'left-0',
		'z-10',
	];

	const el = document.createElement('iframe');

	el.src = v.url;

	iframe.value.classList.replace('hidden', 'flex');
	iframe.value.classList.add(...iframe_classes);

	el.style.border = 'none';
	el.style.width = '100%';
	el.style.height = '100%';

	iframe.value?.appendChild(el);

	window.addEventListener(
		'message',
		function (event) {
			const url = new URL(v.url);
			if (event.origin === url.origin) {
				const data = JSON.parse(event.data);

				if (data.Status === 'FAILED') {
					auth3ds_error.value = 'Auth3DS failed. Please try again.';
					iframe.value?.classList.replace('flex', 'hidden');
					iframe.value?.classList.remove(...iframe_classes);

					el.remove();
				}

				if (data.Status === 'SUCCESS') {
					form.authentication_id = data.AuthenticationId;
					iframe.value?.remove();
					submit_checkout();
				}
			}
		},
		{ once: true }
	);
}
</script>

<style scoped></style>
