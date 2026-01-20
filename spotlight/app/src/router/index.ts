import {
	createRouter,
	createWebHistory,
	type Router,
	type RouteRecordRaw,
	type RouterHistory,
	type RouterOptions,
} from 'vue-router';

import { Callback, Home, NewPost, Notifications, Profile, Search } from '@/views/index.ts';
import { EditFileMove, EditFileScale } from '@/components/data-form/index.ts';
// import Home from '@/views/Home.vue';
// import About from '@/views/About.vue';
// import Callback from '@/views/Callback.vue';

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
		component: Home,
	},
	{
		path: '/new-post',
		name: 'new_post',
		component: NewPost,
		children: [
			{
				path: 'edit-move',
				component: EditFileMove,
			},
			{
				path: 'edit-scale',
				component: EditFileScale,
			},
		],
	},
	{
		path: '/notifications',
		name: 'notifications',
		component: Notifications,
	},
	{
		path: '/profile',
		name: 'profile',
		component: Profile,
	},
	{
		path: '/search',
		name: 'search',
		component: Search,
	},
];

const router_options: RouterOptions = {
	history,
	routes,
};

const router: Router = createRouter(router_options);

export default router;
