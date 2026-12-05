<script setup lang="ts">
import { X } from '@lucide/vue';
import { Button } from '@/components/ui/button';

defineProps<{
    active: boolean;
}>();

defineEmits<{
    reset: [];
}>();
</script>

<template>
    <!-- Apilados en móvil; en fila desde sm. -->
    <div
        class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-end"
        role="search"
    >
        <slot />
        <Button
            v-if="active"
            type="button"
            variant="ghost"
            class="self-start sm:self-auto"
            @click="$emit('reset')"
        >
            <X aria-hidden="true" />
            Limpiar filtros
        </Button>
    </div>
</template>
