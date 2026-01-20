<template>
    <div v-for="result in results" class="p-3 border-b" @click="select(result)">
        <h1>{{ result.place.displayName }}</h1>
        <p class="text-xs text-muted-foreground">
            {{ result.place.formattedAddress }}
        </p>
    </div>

    <div v-if="!results.length && !searching" class="p-3 border-b">
        <h1>Search for Address or click on Map</h1>
        <p class="text-xs text-muted-foreground">please select an item</p>
    </div>
</template>

<script setup lang="ts">
interface Props {
    results: any[];
    searching: boolean;
}

interface Emits {
    (e: "selected", location: any): void;
}

const { results, searching }: Props = defineProps<Props>();
const emit = defineEmits<Emits>();

function select(v: any) {
    emit("selected", v);
}
</script>

<style scoped></style>
