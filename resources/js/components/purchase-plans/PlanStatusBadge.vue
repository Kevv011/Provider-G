<script setup lang="ts">
import { CircleCheck, CircleDashed, PackageCheck } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import type { PurchasePlan } from '@/types';

defineProps<{
    status: PurchasePlan['status'];
}>();
</script>

<template>
    <!-- Ícono + texto: el estado no depende solo del color. -->
    <Badge
        v-if="status.value === 'delivered'"
        class="bg-success text-success-foreground"
    >
        <PackageCheck aria-hidden="true" />
        {{ status.label }}
    </Badge>
    <Badge
        v-else-if="status.value === 'submitted'"
        class="bg-info text-info-foreground"
    >
        <CircleCheck aria-hidden="true" />
        {{ status.label }}
    </Badge>
    <Badge v-else variant="outline">
        <CircleDashed aria-hidden="true" />
        {{ status.label }}
    </Badge>
</template>
