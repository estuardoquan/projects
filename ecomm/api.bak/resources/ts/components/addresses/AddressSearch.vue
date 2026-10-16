<template>
    <div class="relative items-center">
        <Input
            type="text"
            placeholder="Ex: 15 calle 21-43 zona 10 Guatemala"
            class="pl-10 focus-visible:ring-0"
            @keyup="finish"
        />
        <span
            class="absolute start-0 inset-y-0 flex items-center justify-center px-2"
        >
            <Search v-if="!searching" class="size-6 text-muted-foreground" />
            <Loading v-if="searching" :colors="loadingColorScheme" />
        </span>
    </div>
</template>

<script setup lang="ts">
import { computed } from "vue";
import { useAppearance } from "@/ts/composables/useAppearance";
import Loading from "@/ts/components/Loading.vue";
import { Input } from "../ui/input";
import { Search } from "lucide-vue-next";

interface Props {
    searching: boolean;
}

interface Emits {
    (e: "finished_typing", value: string): void;
}
const { searching }: Props = defineProps<Props>();

const emit: Emits = defineEmits<Emits>();

const { appearance } = useAppearance();

const loadingColorScheme = computed(() => {
    let theme;

    if (appearance.value === "system") {
        const mediaQueryList = window.matchMedia(
            "(prefers-color-scheme: dark)",
        );
        theme = mediaQueryList.matches ? "dark" : "light";
    } else {
        theme = appearance.value;
    }

    return theme === "dark"
        ? [{ offset: "100%", value: "#ffffff" }]
        : [{ offset: "100%", value: "#000000" }];
});

let timer: NodeJS.Timeout;

function finish(e: Event) {
    const t: HTMLInputElement = e.target as HTMLInputElement;

    clearTimeout(timer);

    timer = setTimeout(() => {
        emit("finished_typing", t.value);
    }, 500);
}
</script>

<style scoped></style>
