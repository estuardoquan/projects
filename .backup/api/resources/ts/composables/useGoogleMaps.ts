import { Loader } from "@googlemaps/js-api-loader";

export function googleLoad() {
    if (window.google) return window.google;

    throw new Error("Google Maps API not loaded");
}

export function googleMapLoader(): Loader {
    return new Loader({
        apiKey: import.meta.env.VITE_GOOGLE_API_KEY,
        version: "weekly",
        libraries: ["marker", "places"],
    });
}

export async function googleMapPromise() {
    return googleMapLoader().importLibrary("core").then(googleLoad);
}

export function googleMapGeocoder() {
    const g = googleLoad();

    return new g.maps.Geocoder();
}

export function googleMapPlace(id: string) {
    const g = googleLoad();

    return new g.maps.places.Place({ id: id });
}

export function googleMapPlaceMarker(p: any, m: any) {
    const g = googleLoad();

    return new g.maps.marker.AdvancedMarkerElement({
        position: p,
        map: m,
    });
}

export type GeocodeCallback = (
    r: google.maps.GeocoderResult[] | null,
    s: google.maps.GeocoderStatus,
) => void;

export function googleMapGeocoderGeocode(
    o: google.maps.GeocoderRequest,
    c?: GeocodeCallback | null,
) {
    const geocoder = googleMapGeocoder();

    return geocoder.geocode(o, c);
}

export function googleMapPlaceFetchFields(id: string) {
    const place = googleMapPlace(id);

    return place.fetchFields({
        fields: [
            "addressComponents",
            "displayName",
            "formattedAddress",
            "location",
        ],
    });
}
