<template>
    <div class="flex h-screen w-full items-center justify-center px-4">
        <Card class="mx-auto w-sm">
            <CardHeader>
                <CardTitle class="text-2xl"> Authorize </CardTitle>
                <CardDescription> Please confirm: </CardDescription>
            </CardHeader>
            <CardContent>
                <div class="flex justify-around">
                    <Button class="w-2/5" @click="approve">Approve</Button>
                    <Button class="w-2/5" @click="deny">Deny</Button>
                </div>
            </CardContent>
        </Card>
    </div>
</template>

<script setup lang="ts">
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from "@/ts/components/ui/card";

import { Button } from "@/ts/components/ui/button";
import { router } from "@inertiajs/vue3";

interface Props {
    request: {
        client_id: string;
        code_challenge: string;
        code_challenge_method: string;
        redirect_uri: string;
        response_type: string;
        scope: string[];
        state: string;
    };
    authToken: string;
    scopes: string[];
}

const { request, authToken, scopes }: Props = defineProps<Props>();

const url: string = "/oauth/authorize";

const data = {
    state: request.state,
    client_id: request.client_id,
    auth_token: authToken,
};

function approve(e: Event) {
    e.preventDefault();

    router.post(url, data, {
        preserveState: false,
    });
}

function deny(e: Event) {
    e.preventDefault();

    router.delete(url);
}
</script>
