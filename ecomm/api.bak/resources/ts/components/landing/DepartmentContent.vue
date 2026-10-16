<template>
    <h1 class="font-bold text-xl p-2">Buscar por departamento</h1>
    <nav class="flex flex-wrap">
        <div class="w-full md:w-1/2 p-2" v-for="(department, i) in departments">
            <a :href="department.href">
                <div
                    :class="[
                        'h-30 w-full rounded-md object-cover flex flex-col text-center justify-around',
                        i === 0 ? 'bg-red-800' : 'bg-gray-500',
                    ]"
                >
                    <span class="text-4xl font-bold text-background">
                        {{ department.name.toUpperCase() }}
                    </span>
                </div>
            </a>
        </div>
    </nav>
</template>

<script setup lang="ts">
import type { LandingItem } from ".";

interface Props {
    departments: LandingItem[];
}

const { departments }: Props = defineProps<Props>();
</script>

<style scoped></style>
