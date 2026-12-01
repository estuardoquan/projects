export { default as ProductAside } from './ProductAside.vue';
export { default as ProductCarousel } from './ProductCarousel.vue';
export { default as ProductItem } from './ProductItem.vue';
export { default as ProductList } from './ProductList.vue';
export { default as ProductListItem } from './ProductListItem.vue';

export interface ProductVariantMapItem {
	active: string;
	default: boolean;
	open?: boolean;
	options: string[];
}

export type ProductVariantMap = Map<string, ProductVariantMapItem>;
