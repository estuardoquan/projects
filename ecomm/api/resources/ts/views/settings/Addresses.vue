<template>
	<AppLayout :breadcrumbs="breadcrumbItems">
		<Head title="Addresses settings" />

		<SettingsLayout>
			<div class="2xl:w-3/4 w-full space-y-6">
				<HeadingSmall title="Addresses" description="Create or Edit addresses." />
				<AddressContainer />
			</div>
		</SettingsLayout>
	</AppLayout>
</template>

<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

import type { BreadcrumbItem } from '@/ts/types';

import AppLayout from '@/ts/layouts/AppLayout.vue';
import SettingsLayout from '@/ts/layouts/settings/Layout.vue';
import HeadingSmall from '@/ts/components/HeadingSmall.vue';
import AddressContainer from '@/ts/components/addresses/AddressContainer.vue';

const breadcrumbItems: BreadcrumbItem[] = [
	{
		title: 'Settings',
		href: '/settings',
	},
	{
		title: 'Addresses',
		href: '/settings/addresses',
	},
];
</script>
