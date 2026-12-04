<script setup lang="ts">
import { onBeforeUnmount, ref, watch } from 'vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';

const props = withDefaults(
    defineProps<{
        processing?: boolean;
        variant?: 'default' | 'destructive' | 'secondary' | 'outline';
    }>(),
    { processing: false, variant: 'default' },
);

// Spinner con retraso (~200 ms) para evitar parpadeo en respuestas rápidas.
const showSpinner = ref(false);
let timer: ReturnType<typeof setTimeout> | undefined;

watch(
    () => props.processing,
    (processing) => {
        clearTimeout(timer);

        if (processing) {
            timer = setTimeout(() => (showSpinner.value = true), 200);
        } else {
            showSpinner.value = false;
        }
    },
);

onBeforeUnmount(() => clearTimeout(timer));
</script>

<template>
    <Button type="submit" :variant="variant" :disabled="processing">
        <Spinner v-if="showSpinner" aria-hidden="true" />
        <slot />
    </Button>
</template>
