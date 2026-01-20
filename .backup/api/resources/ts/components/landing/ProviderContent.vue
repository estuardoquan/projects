<template>
    <h1 class="font-bold text-xl p-2">Buscar por proveedor</h1>
    <nav class="flex flex-wrap">
        <div class="w-full md:w-1/2 xl:w-1/3 p-2" v-for="provider in providers">
            <a :href="provider.href">
                <img
                    class="h-30 w-full rounded-md object-cover"
                    :src="provider.file"
                    alt=""
                />
            </a>
        </div>
    </nav>
</template>

<script setup lang="ts">
import type { LandingItem } from ".";

interface Props {
    providers: LandingItem[];
}

const { providers }: Props = defineProps<Props>();
</script>
<style scoped></style>
