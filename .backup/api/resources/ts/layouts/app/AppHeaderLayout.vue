<script setup lang="ts">
import AppContent from "@/ts/components/AppContent.vue";
import AppHeader from "@/ts/components/AppHeader.vue";
import AppShell from "@/ts/components/AppShell.vue";
import type { BreadcrumbItemType } from "@/ts/types";

interface Props {
    breadcrumbs?: BreadcrumbItemType[];
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});
</script>

<template>
    <AppShell class="flex-col">
        <AppHeader :breadcrumbs="breadcrumbs" />
        <AppContent>
            <slot />
        </AppContent>
    </AppShell>
</template>
