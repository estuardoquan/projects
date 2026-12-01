<template>
	<svg xmlns="http://www.w3.org/2000/svg" viewBox="0, 0, 200, 32">
		<mask id="smile">
			<rect width="32" height="32" fill="#ffffff" />
			<path
				fill="none"
				stroke-linecap="round"
				stroke="#000000"
				stroke-width="2"
				d="M 6 19 C 8 30, 24 30, 26 19" />
		</mask>
		<circle fill="#ffffff" cx="16" cy="16" r="16" />
		<circle fill="#000000" mask="url(#smile)" cx="16" cy="16" r="16" />
		<text x="32" y="28" style="font-size: 2.5rem">spotlight</text>
	</svg>
</template>

<script setup lang="ts"></script>

<style scoped>
@font-face {
	font-family: Gubblebum;
	font-style: normal;
	font-weight: 300;
	font-display: swap;
	src: url('/public/fonts/gubblebum/GUBBLO___.ttf') format('truetype');
}

text {
	font-family: 'Gubblebum', sans-serif;
}
</style>
