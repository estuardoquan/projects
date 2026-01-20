import type { LucideIcon } from "lucide-vue-next";
import type { Config } from "ziggy-js";

interface Auth {
    user: User;
}

interface BreadcrumbItem {
    title: string;
    href: string;
}

interface NavItem {
    title: string;
    href: string;
    icon?: LucideIcon;
    isActive?: boolean;
}

type AppPageProps<T extends Record<string, unknown> = Record<string, unknown>> =
    T & {
        name: string;
        quote: { message: string; author: string };
        auth: Auth;
        ziggy: Config & { location: string };
        sidebarOpen: boolean;
    };

interface User {
    id: number;
    name: string;
    email: string;
    avatar?: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
    addresses?: any[];
}

type BreadcrumbItemType = BreadcrumbItem;
