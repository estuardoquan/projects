<template>
	<div>
		<div class="flex p-2 border-b">
			<div class="w-1/3 max-w-30 rounded-md bg-white">
				<img
					class="aspect-square object-scale-down scale-75 bg-white"
					:src="product.attributes.default_file"
					alt="" />
			</div>
			<div class="p-2 flex flex-col justify-between w-2/3 grow">
				<div class="w-full">
					<p class="truncate">
						{{ product.attributes.name }}
					</p>
					<span
						v-for="v in variants"
						class="text-xs text-muted-foreground border rounded p-1">
						{{ v }}
					</span>
					<div class="flex gap-1 justify-start items-center">
						<div v-for="plu in plus">
							<span class="text-xs text-muted-foreground p-1">
								x{{ multiplier }}
							</span>
							<span class="text-xs p-1">{{ plu.attributes.sku }}</span>
						</div>
						<span v-if="plus.length > 1" class="text-xs text-muted-foreground p-1">
							<Boxes :size="16" />
						</span>
					</div>
				</div>
				<div class="w-full flex justify-between items-center">
					<span>{{ total }}</span>
					<div>
						<div class="w-auto flex gap-2 items-center">
							<span class="text-xs text-muted-foreground p-1">
								x{{ quantity }}
							</span>
							<DropdownMenu>
								<DropdownMenuTrigger as-child>
									<Ellipsis class="size-5" />
									<span class="sr-only">More</span>
								</DropdownMenuTrigger>
								<DropdownMenuContent
									class="w-48 rounded-lg"
									side="bottom"
									:align="'start'">
									<DropdownMenuItem @click="view_product">
										<Forward class="text-muted-foreground" />
										<span>View</span>
									</DropdownMenuItem>
									<DropdownMenuSeparator />
									<DropdownMenuItem @click="order_storage.quantity.add(hash, 1)">
										<Plus class="text-muted-foreground" />
										<span>Add</span>
									</DropdownMenuItem>
									<DropdownMenuSeparator />
									<DropdownMenuItem @click="order_storage.quantity.sub(hash, 1)">
										<Minus class="text-muted-foreground" />
										<span>Subtract</span>
									</DropdownMenuItem>
									<DropdownMenuSeparator />
									<DropdownMenuItem
										@click="order_storage.remove_order_detail(hash)">
										<Trash class="text-muted-foreground" />
										<span>Remove</span>
									</DropdownMenuItem>
								</DropdownMenuContent>
							</DropdownMenu>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</template>

<script setup lang="ts">
import {
	DropdownMenu,
	DropdownMenuContent,
	DropdownMenuItem,
	DropdownMenuSeparator,
	DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { order_storage } from '@/composables/cart';
import { computed, type ComputedRef } from 'vue';
import { Boxes, Ellipsis, Forward, Minus, Plus, Trash } from 'lucide-vue-next';
import { injectDialogRootContext } from 'reka-ui';
import { useRouter } from 'vue-router';
import { currencyFormatter } from '@/composables/helpers';

interface Props {
	hash: string;
	plus: any;
	product: ProductData;
	quantity: number;
	variants: string[];
}

const { hash, plus, product, quantity }: Props = defineProps<Props>();

const total: ComputedRef<string> = computed(() => {
	const p = quantity * product.attributes.multiplier * plus_price.value;

	return currencyFormatter.format(p);
});

const plus_price: ComputedRef<number> = computed(() => {
	return plus.reduce((m: any, n: any) => m + n.attributes.price, 0);
});

const multiplier: ComputedRef<number> = computed(() => {
	return product.attributes.multiplier ? product.attributes.multiplier : 1;
});

const rootContext = injectDialogRootContext();
const router = useRouter();

function view_product() {
	rootContext.onOpenChange(false);
	router.push(`/products/${product.id}`);
}
</script>
