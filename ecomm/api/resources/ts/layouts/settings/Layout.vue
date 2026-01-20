<script setup lang="ts">
import {
    NavigationMenu,
    NavigationMenuItem,
    NavigationMenuLink,
    NavigationMenuList,
    navigationMenuTriggerStyle,
} from "@/ts/components/ui/navigation-menu";
import Heading from "@/ts/components/Heading.vue";
import { Separator } from "@/ts/components/ui/separator";
import type { NavItem } from "@/ts/types";
import { Link, usePage } from "@inertiajs/vue3";

const sidebarNavItems: NavItem[] = [
    {
        title: "Addresses",
        href: "/settings/addresses",
    },
    {
        title: "Profile",
        href: "/settings/profile",
    },
    {
        title: "Password",
        href: "/settings/password",
    },
    {
        title: "Appearance",
        href: "/settings/appearance",
    },
];

const page = usePage();

const currentPath = location.pathname;
</script>

<template>
    <div class="px-4 py-6">
        <Heading
            title="Settings"
            description="Manage your profile and account settings"
        />

        <Separator class="my-6 hidden xl:block" />

        <div class="flex flex-col xl:flex-row">
            <aside class="w-full xl:w-1/5 mb-3">
                <NavigationMenu>
                    <NavigationMenuList class="xl:flex-col xl:items-start">
                        <NavigationMenuItem
                            v-for="item in sidebarNavItems"
                            :key="item.href"
                        >
                            <Link
                                :href="item.href"
                                class="w-full"
                                :class="[
                                    navigationMenuTriggerStyle(),
                                    item.href === currentPath ? 'bg-muted' : '',
                                    'rounded-full border xl:border-none',
                                ]"
                            >
                                {{ item.title }}
                            </Link>
                        </NavigationMenuItem>
                    </NavigationMenuList>
                </NavigationMenu>
            </aside>

            <Separator class="my-6 xl:hidden" />

            <div class="flex-1 xl:max-w-4/">
                <section class="space-y-12">
                    <slot />
                </section>
            </div>
        </div>
    </div>
</template>
