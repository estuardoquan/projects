<template>
	<NavigationBar />
	<container class="p-2">
		<RouterView />
	</container>
	<!-- <NavigationBar
		:navbar_height="navbar_height"
		:container_scroll="container_scroll"
		@update_navbar_height="set_navbar_height" />
	<container
		:navbar_height="navbar_height"
		:container_scroll="container_scroll"
		@update_container_scroll="set_container_scroll"
		class="p-2">
		<RouterView />
	</container> -->
</template>
<script setup lang="ts">
import { ref, type Ref } from 'vue';
import { NavigationBar } from '@/components/header';
import Container from '@/components/Container.vue';

const navbar_height: Ref<number> = ref(0);
const container_scroll: Ref<boolean> = ref(false);

// function set_navbar_height(value: number): void {
// 	navbar_height.value = value;
// }

// function set_container_scroll(value: boolean): void {
// 	container_scroll.value = value;
// }
</script>

<style lang="css">
/* body {
	margin: 0;
}

.nav-link {
	color: var(--bs-gray-200);
}

.nav-link:hover {
	color: var(--bs-gray-600);
}

*/
</style>
