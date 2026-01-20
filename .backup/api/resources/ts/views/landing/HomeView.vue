<template>
    <header class="p-2">
        <div class="flex items-center justify-between gap-1 p-2">
            <img class="w-30 dark:invert" :src="logo" alt="" />
            <div v-if="!user" class="text-sm">
                <Button>
                    <a href="/register"> Register </a>
                </Button>
            </div>
            <div v-if="user" class="flex items-center">
                <DropdownMenu>
                    <DropdownMenuTrigger as-child>
                        <div class="flex items-center">
                            <div class="px-2">
                                <ChevronsUpDown class="size-3" />
                            </div>
                            <UserInfo :show-name="false" :user="user" />
                        </div>
                    </DropdownMenuTrigger>
                    <DropdownMenuContent
                        class="w-(--reka-dropdown-menu-trigger-width) min-w-56 rounded-lg"
                        align="end"
                        :side-offset="4"
                    >
                        <UserMenuContent :user="user" />
                    </DropdownMenuContent>
                </DropdownMenu>
            </div>
        </div>
        <div
            class="pt-2 w-full border-b border-dashed border-b-accent-foreground"
        >
            <!-- <NavigationMenu class="pb-2">
                <NavigationMenuList>
                    <NavigationMenuItem v-for="item in navigation_menu">
                        <NavigationMenuLink :href="item.href">
                            {{ item.name }}
                        </NavigationMenuLink>
                    </NavigationMenuItem>
                </NavigationMenuList>
            </NavigationMenu> -->
            <!-- <Nav /> -->
        </div>
        <!-- <Button>Login</Button> -->
    </header>
    <main class="xl:w-2/3 xl:m-auto">
        <!-- <section class="overflow-hidden inline-flex w-full">
            <template v-for="_ in 4">
                <ul class="flex items-center animate-scroll-x min-w-max">
                    <li v-for="img in provider_images">
                        <img :src="img" class="h-14" />
                    </li>
                </ul>
            </template>
        </section> -->
        <section class="p-2">
            <h1 class="text-4xl p-2 font-roboto font-bold">
                Visita nuestra nueva tienda
            </h1>
            <nav class="p-2">
                <a :href="shop_url">
                    <div
                        class="h-30 w-full rounded-md object-cover bg-cyan-600 flex flex-col justify-around"
                    >
                        <div class="flex items-center gap-1 justify-center">
                            <!-- <Store :size="35" /> -->
                            <span
                                class="text-4xl font-extrabold font-roboto text-background"
                            >
                                SHOP
                            </span>
                        </div>
                    </div>
                </a>
            </nav>
            <ProviderContent :providers="providers" />
            <DepartmentContent :departments="departments" />
        </section>
        <section class="p-2 pt-0">
            <WelcomeContent />
            <AboutContent />
        </section>
    </main>
</template>

<script setup lang="ts">
// import { computed, reactive, watch, type Reactive } from "vue";
import { usePage } from "@inertiajs/vue3";
import {
    DropdownMenu,
    DropdownMenuContent,
    // DropdownMenuSeparator,
    DropdownMenuTrigger,
    // DropdownMenuGroup,
    // DropdownMenuItem,
} from "@/ts/components/ui/dropdown-menu";
// import {
//     NavigationMenu,
//     NavigationMenuItem,
//     NavigationMenuLink,
//     NavigationMenuList,
// } from "@/ts/components/ui/navigation-menu";
// import TextLink from "@/ts/components/TextLink.vue";
import type { User } from "@/ts/types";
import { ChevronsUpDown, Store } from "lucide-vue-next";
import { Button } from "@/ts/components/ui/button";
import UserMenuContent from "@/ts/components/UserMenuContent.vue";
import UserInfo from "@/ts/components/UserInfo.vue";
import {
    AboutContent,
    ProviderContent,
    DepartmentContent,
    WelcomeContent,
    type LandingItem,
} from "@/ts/components/landing";

// interface NavigationItem {
//     href?: string;
//     name: string;
//     items?: any[];
// }

const page = usePage();
const user = page.props.auth.user as User;
const logo = page.props.logo as string;
const providers = page.props.providers as LandingItem[];
const departments = page.props.departments as LandingItem[];
const shop_url = import.meta.env.VITE_SHOP_URL;

// const navigation_menu: Reactive<NavigationItem[]> = reactive([
//     {
//         href: "/",
//         name: "Inicio",
//     },
//     {
//         name: "Proveedores",
//         items: providers,
//     },
//     // {
//     //     href: "",
//     //     name: "Contacto",
//     //     active: false,
//     // },
//     {
//         href: "",
//         name: "Categorias",
//     },
//     {
//         href: "https://vite.recsa.local",
//         name: "Tienda",
//     },
// ]);
</script>
