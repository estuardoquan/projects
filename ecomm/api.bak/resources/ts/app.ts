import "@/css/app.css";

import { createApp, h, type DefineComponent, type Plugin } from "vue";
import { createInertiaApp } from "@inertiajs/vue3";
import { initializeTheme } from "./composables/useAppearance";

interface Setup {
    el: HTMLElement;
    App: DefineComponent;
    props: Record<string, any>;
    plugin: Plugin;
}

createInertiaApp({
    resolve: (name: string) => {
        const views: Record<string, DefineComponent> = import.meta.glob(
            "./views/**/*.vue",
            { eager: true },
        );

        return views[`./views/${name}.vue`];
    },
    setup({ el, App, props, plugin }: Setup) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
});

initializeTheme();
