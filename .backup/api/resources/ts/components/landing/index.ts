export { default as AboutContent } from "./AboutContent.vue";
export { default as DepartmentContent } from "./DepartmentContent.vue";
export { default as ProviderContent } from "./ProviderContent.vue";
export { default as WelcomeContent } from "./WelcomeContent.vue";
// export { default as Nav } from "./Nav.vue";

export interface LandingItem {
    href: string;
    name: string;
    slug: string;
    file?: string;
}
