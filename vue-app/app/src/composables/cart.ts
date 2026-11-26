import { computed, reactive, ref, type ComputedRef, type Reactive, type Ref } from 'vue';

import { add, encode_sha256, sub } from './helpers.ts';
import { get_storage_item, set_storage_item, remove_storage_item } from './storage.ts';
import { env } from './env.ts';
import axios, { AxiosError } from 'axios';
import { user } from './oauth.ts';

interface OrderProductItem {
	name: string;
	price?: number;
	quantity: number;
	plus: PlusData[];
}

type OrderMap = Reactive<Map<string, any>>;

interface OrderStorage {
	destroy(): void;
	load(): OrderMap;
	save(value: OrderMap): void;
	quantity: {
		__(id: string, value: number, f: (a: number, b: number) => number): void;
		add(id: string, value: number): void;
		sub(id: string, value: number): void;
	};
	remove_product(id: string): void;
	add_product(id: string, value: OrderProductItem): void;
	clear(...items: string[]): void;
	clear_all(): void;
}

/**
 * Without the reactive wrap around oauth_storage, oauth_check wont update.
 * clear() method has to set property to null before removing from Storage.
 */
const order_storage: Reactive<any> = reactive({
	add_order_detail(value: any): void {
		const index = value.plus.reduce((m: any, n: any) => {
			return `${m}:${n.id}`;
		}, value.product.id);

		const hash = encode_sha256(index);
		const detail: any | undefined = order_map.get(hash);

		if (!detail) {
			order_map.set(hash, {
				plus: value.plus,
				product: value.product,
				quantity: 0,
				variants: value.variants,
			});
		}
		order_storage.quantity.add(hash, value.quantity);
		order_storage.save(order_map);
	},
	remove_order_detail(hash: string): void {
		order_map.delete(hash);
		order_storage.save(order_map);
	},
	destroy(): void {
		set_storage_item('order', null);
	},
	save(value: any): void {
		set_storage_item('order', [...value]);
	},
	load(): Map<string, any> {
		const order = get_storage_item('order');

		if (order === null) {
			return new Map();
		}

		return new Map(order);
	},
	reload() {
		order_storage.save(order_map);
	},
	quantity: {
		__(id: string, value: number, f: (a: number, b: number) => number): void {
			const product: any | undefined = order_map.get(id);

			if (!product) return;

			const q = f(Number(product.quantity), Number(value));

			product.quantity = q;
		},
		add(hash: string, value: number): void {
			order_storage.quantity.__(hash, value, add);
		},
		sub(hash: string, value: number): void {
			order_storage.quantity.__(hash, value, sub);
		},
	},
	clear(...items: string[]): void {
		for (const item of items) {
			switch (item) {
				case 'order':
					order_storage.destroy();
					break;
				default:
					break;
			}

			remove_storage_item(item);
		}
	},
	clear_all(): void {
		order_storage.clear('order');
	},
});

const order_map: OrderMap = reactive(order_storage.load());

export { order_storage, order_map, type OrderProductItem, type OrderStorage };

export async function create_order(): Promise<OrderResource | null> {
	try {
		const res: OrderResource = await axios.post(
			`${env.backend_url}/api/v1/shop/orders`,
			{
				data: {
					type: 'orders',
					relationships: {
						user: {
							data: {
								type: 'users',
								id: user.id,
							},
						},
					},
				},
			},
			{
				headers: {
					'Content-Type': 'application/vnd.api+json',
				},
			}
		);

		return res;
	} catch (error: any) {
		console.log(error);
		return error.response;
	}
}

export async function create_order_detail(
	v: any,
	o: OrderData
): Promise<OrderDetailResource | null> {
	const data = serialize_order_detail(v, o);

	try {
		const res: OrderDetailResource = await axios.post(
			`${env.backend_url}/api/v1/shop/order-details`,
			{
				data: data,
			},
			{
				headers: {
					'Content-Type': 'application/vnd.api+json',
					Accept: 'application/vnd.api+json',
				},
			}
		);

		return res;
	} catch (error: any) {
		console.log(error.response);
		return null;
	}
}

export function serialize_order_detail(v: any, o: OrderData) {
	return {
		type: 'order-details',
		attributes: {
			quantity: v.quantity,
		},
		relationships: {
			plus: {
				data: v.plus.map((p: PlusData) => {
					return {
						id: p.id,
						type: p.type,
					};
				}),
			},
			product: {
				data: {
					id: v.product.id,
					type: v.product.type,
				},
			},
			order: {
				data: {
					id: o.id,
					type: o.type,
				},
			},
		},
	};
}
