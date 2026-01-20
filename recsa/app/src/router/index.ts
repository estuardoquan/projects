import {
	createRouter,
	createWebHistory,
	type Router,
	type RouteRecordRaw,
	type RouterHistory,
	type RouterOptions,
} from 'vue-router';

import {
	Callback,
	// Home,
	Product,
	Products,
} from '@/views/index.ts';
import { EditFileMove, EditFileScale } from '@/components/data-form/index.ts';

const history: RouterHistory = createWebHistory();

const routes: RouteRecordRaw[] = [
	{
		path: '/auth/callback',
		name: 'callback',
		component: Callback,
	},
	{
		path: '/',
		name: 'home',
		component: Products,
	},
	{
		path: '/categories/:id',
		name: 'categories',
		component: Products,
	},
	{
		path: '/subcategories/:id',
		name: 'subcategories',
		component: Products,
	},
	{
		path: '/departments/:id',
		name: 'departments',
		component: Products,
	},
	{
		path: '/providers/:id',
		name: 'providers',
		component: Products,
	},
	{
		path: '/products/:id',
		name: 'product',
		component: Product,
	},
];

const router_options: RouterOptions = {
	history,
	routes,
};

const router: Router = createRouter(router_options);

export default router;
