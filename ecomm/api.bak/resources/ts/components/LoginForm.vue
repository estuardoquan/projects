<template>
    <form :class="cn('flex flex-col gap-6', props.class)" @submit="submit">
        <div class="flex flex-col items-center gap-2 text-center">
            <h1 class="text-2xl font-bold">Login to your account</h1>
            <p class="text-muted-foreground text-sm text-balance">
                Enter your email below to login to your account
            </p>
        </div>
        <div class="grid gap-6">
            <div class="grid gap-3">
                <Label for="email">Email</Label>
                <Input
                    v-model="email"
                    id="email"
                    type="email"
                    placeholder="me@example.com"
                    autocomplete="username"
                    required
                />
            </div>
            <div class="grid gap-3">
                <div class="flex items-center">
                    <Label for="password">Password</Label>
                    <a
                        href="#"
                        class="ml-auto text-sm underline-offset-4 hover:underline"
                    >
                        Forgot your password?
                    </a>
                </div>
                <Input
                    v-model="password"
                    id="password"
                    type="password"
                    autocomplete="current-password"
                    required
                />
            </div>
            <Button type="submit" class-name="w-full"> Login </Button>
        </div>
        <div class="text-center text-sm">
            Don't have an account?
            <TextLink
                href="/register"
                class="underline underline-offset-4"
                :tabindex="6"
            >
                Sign up
            </TextLink>
        </div>
    </form>
</template>

<script setup lang="ts">
import {
    reactive,
    ref,
    type HTMLAttributes,
    type Reactive,
    type Ref,
} from "vue";
import { cn } from "@/ts/lib/utils";
import { Button } from "@/ts/components/ui/button";
import { Input } from "@/ts/components/ui/input";
import { Label } from "@/ts/components/ui/label";
import { router } from "@inertiajs/vue3";
import TextLink from "./TextLink.vue";

interface LoginForm {
    email: string;
    password: string;
}

const form: Reactive<LoginForm> = reactive({
    email: "",
    password: "",
});

const email: Ref<string> = ref("");
const password: Ref<string> = ref("");

function submit(e: Event) {
    e.preventDefault();

    router.post(
        "/login",
        {
            email: email.value,
            password: password.value,
        },
        {
            onFinish: () => {
                email.value = "";
                password.value = "";
            },
        },
    );
}

const props = defineProps<{
    class?: HTMLAttributes["class"];
}>();
</script>
