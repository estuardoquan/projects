<template>
	<div class="space-y-6">
		<AddressTabs :tabs="tabs" @select_tab="(v) => (selected_tab = v)" />

		<div v-if="selected_tab === 0" class="space-y-6">
			<div class="xl:max-h-141 xl:overflow-scroll no-scrollbar">
				<AddressList :addresses @address-selected="address_selected" />
			</div>
			<Button @click="() => (selected_tab = 1)"> Create new address </Button>
			<InputError v-if="error" :message="error" />
		</div>
		<div v-if="selected_tab === 1 && !verify_address">
			<div class="xl:flex xl:flex-row-reverse xl:justify-end space-y-6">
				<div class="xl:w-2/3 h-80 xl:h-150 rounded-md overflow-clip">
					<GoogleMap
						ref="google-map"
						:api-promise="googleMapPromise()"
						mapId="MAP_ID"
						style="width: 100%; height: 100%"
						:center="center"
						:zoom="12"
						:color-scheme="mapColorScheme"
						:street-view-control="false"
						:map-type-control="false"
						:clickable-icons="false"
						@click="handle_results" />
				</div>

				<div class="xl:w-1/3 xl:pr-3">
					<AddressSearch :searching="searching" @finished_typing="(v) => (search = v)" />
					<div class="xl:max-h-141 xl:overflow-scroll no-scrollbar">
						<AddressSearchList
							:results="places_results"
							:searching="searching"
							@selected="(v) => (selected_place = v)" />
					</div>
				</div>
			</div>

			<div>
				<Button
					class="w-full xl:w-1/3"
					@click="() => (verify_address = true)"
					:disabled="!places_results.length">
					Verify
				</Button>
			</div>
		</div>
		<div v-if="selected_tab === 1 && verify_address">
			<AddressesForm
				:submit_url="address_form"
				:place="selected_place"
				@cancel-form="address_reset" />
		</div>
	</div>
</template>

<script setup lang="ts">
import { GoogleMap } from 'vue3-google-map';

import {
	googleMapGeocoderGeocode,
	googleMapPlaceFetchFields,
	googleMapPlaceMarker,
	googleMapPromise,
} from '@/ts/composables/useGoogleMaps';
import { useAppearance } from '@/ts/composables/useAppearance';

import AddressesForm from '@/ts/components/addresses/AddressForm.vue';
import {
	computed,
	reactive,
	ref,
	useTemplateRef,
	watch,
	type ComputedRef,
	type Reactive,
	type Ref,
} from 'vue';
import AddressSearchList from './AddressSearchList.vue';
import AddressSearch from './AddressSearch.vue';
import AddressTabs from './AddressTabs.vue';
import { BookUser, MapPinPlus } from 'lucide-vue-next';
import { Button } from '../ui/button';
import { useForm, usePage } from '@inertiajs/vue3';
import InputError from '../InputError.vue';
import AddressList from './AddressList.vue';

interface Props {
	error: string | undefined;
	address_form?: string;
	addresses: any[];
}

interface Emits {
	(e: 'selected-address'): void;
}

const emit: Emits = defineEmits<Emits>();

const { error, address_form = '/settings/addresses', addresses }: Props = defineProps<Props>();

const verify_address = ref(false);

const tabs = computed(() => {
	const t = [
		{
			label: 'Addresses',
			disabled: false,
			icon: BookUser,
		},
		{
			label: 'Map',
			disabled: false,
			icon: MapPinPlus,
		},
	];

	return t.map((v, i) => ({
		...v,
		selected: selected_tab.value === i,
	}));
});

const selected_tab = ref(0);
const center = { lat: 14.6349, lng: -90.5069 };

const map = useTemplateRef('google-map');
const marker: Ref<google.maps.marker.AdvancedMarkerElement | null> = ref(null);

const places_results: Reactive<any[]> = reactive([]);
const selected_place: Ref<any> = ref(null);
const search: Ref<string> = ref('');
const searching: Ref<boolean> = ref(false);

const { appearance } = useAppearance();
const mapColorScheme: ComputedRef<google.maps.ColorScheme> = computed(() => {
	let v;
	switch (appearance.value) {
		case 'light':
			v = 'LIGHT';
			break;
		case 'dark':
			v = 'DARK';
			break;
		default:
			v = 'FOLLOW_SYSTEM';
			break;
	}

	return v as google.maps.ColorScheme;
});

async function handle_results(value: any) {
	if (!!places_results.length) places_results.length = 0;

	if (!value) return;

	const o = typeof value === 'string' ? { address: value } : { location: value.latLng };

	searching.value = true;
	try {
		const geocode = await googleMapGeocoderGeocode(o);

		if (!geocode) return;

		const places = await Promise.all(
			geocode.results.map(({ place_id }: any) => googleMapPlaceFetchFields(place_id))
		);

		if (!places || places.length === 0) return;

		selected_place.value = places[0];

		places_results.push(...places);
	} catch (error) {
		console.log(error);
	} finally {
		searching.value = false;
	}
}

function place_marker(position: any) {
	if (!map.value || !map.value.map) return;

	if (marker.value) marker.value.remove();

	marker.value = googleMapPlaceMarker(position, map.value.map);
	map.value.map.panTo(position);
}

function address_reset() {
	places_results.length = 0;
	selected_place.value = null;
	selected_tab.value = 0;
	verify_address.value = false;
}

const form = useForm({ address_id: '' });

function address_selected(id: string) {
	if (!id) {
		emit('selected-address');
		return;
	}

	form.address_id = id;

	form.patch(address_form, {
		preserveScroll: true,
		preserveState: true,
		onSuccess: () => {
			form.reset();
			emit('selected-address');
		},
		onError: (errors: any) => {
			console.log(errors);
		},
	});
}

watch(
	() => (map.value ? map.value.ready : false),
	(ready: boolean): void => {
		if (!ready) return;

		const selected = selected_place.value;

		let c = center;

		if (selected) c = selected.place.location;

		place_marker(c);
	}
);
watch(search, handle_results);
watch(selected_place, (selected): void => {
	if (!selected) return;

	place_marker(selected.place.location);
});
</script>
