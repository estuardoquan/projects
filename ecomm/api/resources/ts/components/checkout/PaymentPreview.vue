<template>
	<div
		class="mx-auto credit-card relative w-[340px] h-[190px] bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl shadow-lg text-white p-5 font-mono">
		<!-- Card chip -->
		<div class="chip absolute top-5 left-5 w-12 h-10 bg-gray-300 rounded-md"></div>

		<!-- Card number -->
		<div class="card-number mt-16 text-xl tracking-wider">
			{{ formattedCardNumber || '#### #### #### ####' }}
		</div>

		<!-- Cardholder name and expiry -->
		<div class="flex justify-between mt-6">
			<div class="cardholder">
				<div class="text-xs">Cardholder</div>
				<div class="text-sm uppercase">{{ card.cardHolder || 'JOHN DOE' }}</div>
			</div>
			<div class="expiry">
				<div class="text-xs">Expires</div>
				<div class="text-sm">
					{{
						card.expirationMonth
							? card.expirationMonth < 10
								? '0' + card.expirationMonth
								: card.expirationMonth
							: 'MM'
					}}
					/
					{{ card.expirationYear ? card.expirationYear.toString().slice(-2) : 'YY' }}
				</div>
			</div>
		</div>

		<!-- CVV -->
		<div class="cvv absolute top-5 right-5 text-sm">
			<span class="text-xs">CVV</span>
			<div>{{ card.cvv || '***' }}</div>
		</div>

		<!-- Card brand logo (simplified) -->
		<!-- <div class="absolute bottom-5 right-5 text-xs opacity-75">VISA</div> -->
	</div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
interface Props {
	card: {
		number: string;
		cardHolder: string;
		expirationMonth: string | number;
		expirationYear: string | number;
		cvv: string;
	};
}

const { card }: Props = defineProps<Props>();

const formattedCardNumber = computed(() => {
	if (!card.number) return '';
	const cleaned = card.number.replace(/\D/g, '');
	const groups = [];
	for (let i = 0; i < cleaned.length; i += 4) {
		groups.push(cleaned.slice(i, i + 4));
	}
	return groups.join(' ');
});
</script>

<style scoped>
.credit-card {
	perspective: 1000px;
	transform-style: preserve-3d;
	transition: transform 0.3s;
}

.credit-card:hover {
	transform: rotateY(10deg) rotateX(5deg);
}

.chip {
	background: linear-gradient(135deg, #f4f4f4 0%, #d4d4d4 100%);
}
</style>
