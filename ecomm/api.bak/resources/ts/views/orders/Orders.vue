<template>
	<AppLayout :breadcrumbs="breadcrumbItems">
		<Head title="Orders" />

		<OrdersLayout>
			<div class="2xl:w-3/4 w-full space-y-6">
				<HeadingSmall title="Orders" description="Manage your orders" />
			</div>
			<OrderList :orders />
		</OrdersLayout>
	</AppLayout>
</template>

<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';

import type { BreadcrumbItem } from '@/ts/types';

import AppLayout from '@/ts/layouts/AppLayout.vue';
import OrdersLayout from '@/ts/layouts/orders/Layout.vue';
import HeadingSmall from '@/ts/components/HeadingSmall.vue';
import OrderList from '@/ts/components/orders/OrderList.vue';

const breadcrumbItems: BreadcrumbItem[] = [
	{
		title: 'Orders',
		href: '/orders',
	},
];

const page = usePage();

const { orders }: any = page.props;
</script>
