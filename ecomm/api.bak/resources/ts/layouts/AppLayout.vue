<script setup lang="ts">
import AppLayout from "@/ts/layouts/app/AppSidebarLayout.vue";
import type { BreadcrumbItemType } from "@/ts/types";

interface Props {
    breadcrumbs?: BreadcrumbItemType[];
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <slot />
    </AppLayout>
</template>
