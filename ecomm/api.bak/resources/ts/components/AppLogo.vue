<script setup lang="ts">
import AppLogoIcon from "@/ts/components/AppLogoIcon.vue";
</script>

<template>
    <div
        class="flex aspect-square size-8 items-center justify-center rounded-md bg-sidebar-primary text-sidebar-primary-foreground"
    >
        <AppLogoIcon class="dark:invert" />
    </div>
    <div class="grid flex-1 text-left text-lg">
        <span class="mb-0.5 truncate leading-tight font-semibold">
            Grupo Recsa
        </span>
    </div>
</template>
