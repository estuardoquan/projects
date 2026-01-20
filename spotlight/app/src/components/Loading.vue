<template>
	<div>
		<svg xmlns="http://www.w3.org/2000/svg" width="50" viewBox="0 0 32 32">
			<defs>
				<linearGradient id="gradient">
					<stop offset="0%" :stop-color="gradient_colors[0]" />
					<stop offset="100%" :stop-color="gradient_colors[1]" />
				</linearGradient>
			</defs>
			<circle
				:cx="center"
				:cy="center"
				:r="r"
				fill="none"
				stroke="url(#gradient)"
				stroke-width="2"
				stroke-linecap="round"
				:stroke-dasharray="stroke_dasharray"
				:transform="transform" />
		</svg>
	</div>
</template>

<script setup lang="ts">
import { computed, onMounted, reactive, type Reactive } from 'vue';

interface Stroke {
	dash: number;
	gap: number;
	rotate: number;
}

const gradient_colors: string[] = ['#efadce', '#a6e9d5'];
const center: number = 16;

const r: number = 14;
const c: number = 2 * Math.PI * r;

const stroke: Reactive<Stroke> = reactive({
	dash: 0,
	gap: c,
	rotate: 0,
});

const stroke_dasharray = computed((): string => {
	return `${stroke.dash} ${stroke.gap}`;
});
const transform = computed((): string => {
	return `rotate(${stroke.rotate} ${center} ${center})`;
});

/**
 * Sine squared function of t:
 * Value oscilates between [0,1];
 */
function sin_sqrd(t: number): number {
	return Math.pow(Math.sin(t), 2);
}

function loading(s: Stroke, t: number, dt: number, A_rotate: number): void {
	setTimeout((): void => {
		t += dt;
		t = Number(t.toFixed(2));

		s.dash = sin_sqrd(t) * c;
		s.gap = (1 - sin_sqrd(t)) * c;
		s.rotate = (A_rotate * t) % 360;

		loading(s, t, dt, A_rotate);
	}, 10);
}

onMounted(() => {
	loading(stroke, 0, 0.01, 500);
});
</script>

<style></style>
