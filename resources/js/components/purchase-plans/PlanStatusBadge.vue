<script setup lang="ts">
import { CircleCheck, CircleDashed } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import type { PurchasePlan } from '@/types';

defineProps<{
    status: PurchasePlan['status'];
}>();
</script>

<template>
    <!-- Ícono + texto: el estado no depende solo del color. -->
    <Badge
        :variant="status.value === 'submitted' ? 'default' : 'outline'"
        :class="
            status.value === 'submitted'
                ? 'bg-success text-success-foreground'
                : ''
        "
    >
        <CircleCheck v-if="status.value === 'submitted'" aria-hidden="true" />
        <CircleDashed v-else aria-hidden="true" />
        {{ status.label }}
    </Badge>
</template>
