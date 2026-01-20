<template>
	<div class="space-y-6">
		<Separator />
		<div v-for="order in orders" class="space-y-6">
			<div>
				<div class="flex w-full justify-between">
					<p class="truncate">Order : {{ order.id }}</p>
				</div>
				<p class="bold text-muted-foreground text-sm">{{ order.updated_at }}</p>
			</div>

			<div v-if="order.payment_method" class="text-sm space-y-3">
				<div>
					<span v-if="order.payment_method.bin.brand">
						{{ order.payment_method.bin.brand }},
					</span>
					<span v-if="order.payment_method.bin.issuerName">
						{{ order.payment_method.bin.issuerName }},
					</span>
					<span v-if="order.payment_method.bin.countryCode">
						{{ order.payment_method.bin.countryCode }}
					</span>
				</div>
				<div>
					<p>{{ order.payment_method.safe_number }}</p>
					<p>{{ order.payment_method.valid }}</p>
					<p>{{ order.payment_method.cardHolder }}</p>
				</div>
			</div>
			<Separator />
		</div>
	</div>
</template>

<script setup lang="ts">
import Separator from '../ui/separator/Separator.vue';

interface Props {
	orders: any[];
}

const { orders }: Props = defineProps<Props>();
</script>

<style scoped></style>
