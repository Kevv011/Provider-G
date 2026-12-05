<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();

const LOGO_PATH = '/resources/ProviderG-logo/ProviderG-logo/svg';
</script>

<template>
    <div
        class="flex min-h-svh flex-col items-center justify-center gap-6 bg-background p-6 md:p-10"
    >
        <div class="w-full max-w-sm">
            <div class="flex flex-col gap-8">
                <div class="flex flex-col items-center gap-4">
                    <Link
                        :href="home()"
                        class="flex flex-col items-center gap-2 font-medium"
                    >
                        <!-- Logo horizontal: a color en claro, blanco en oscuro. -->
                        <img
                            :src="`${LOGO_PATH}/logo-horizontal-color.svg`"
                            alt="ProviderG"
                            width="500"
                            height="112"
                            class="mb-1 h-11 w-auto dark:hidden"
                        />
                        <img
                            :src="`${LOGO_PATH}/logo-horizontal-blanco.svg`"
                            alt="ProviderG"
                            width="500"
                            height="112"
                            class="mb-1 hidden h-11 w-auto dark:block"
                        />
                    </Link>
                    <div class="space-y-2 text-center">
                        <h1 class="text-xl font-medium">{{ title }}</h1>
                        <p class="text-center text-sm text-muted-foreground">
                            {{ description }}
                        </p>
                    </div>
                </div>
                <slot />
            </div>
        </div>
    </div>
</template>
