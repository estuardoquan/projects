<template>
	<ProductListContainer :name="route_name" :id="id" />
</template>

<script setup lang="ts">
import { ref, watch, type Ref } from 'vue';
import { useRoute, type RouteLocation } from 'vue-router';
import ProductListContainer from '@/components/products/ProductListContainer.vue';

const route: RouteLocation = useRoute();

const route_name: Ref<any> = ref(route.name);
const id: Ref<any> = ref(route.params.id);

watch(route, (new_route) => {
	route_name.value = new_route.name;
	id.value = new_route.params.id;
});
</script>

<style></style>
