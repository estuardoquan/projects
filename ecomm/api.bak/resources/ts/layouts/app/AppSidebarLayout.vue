<script setup lang="ts">
import AppContent from "@/ts/components/AppContent.vue";
import AppShell from "@/ts/components/AppShell.vue";
import AppSidebar from "@/ts/components/AppSidebar.vue";
import AppSidebarHeader from "@/ts/components/AppSidebarHeader.vue";
import type { BreadcrumbItemType } from "@/ts/types";

interface Props {
    breadcrumbs?: BreadcrumbItemType[];
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});
</script>

<template>
    <AppShell variant="sidebar">
        <AppSidebar />
        <AppContent variant="sidebar" class="overflow-x-hidden">
            <AppSidebarHeader :breadcrumbs="breadcrumbs" />
            <slot />
        </AppContent>
    </AppShell>
</template>
