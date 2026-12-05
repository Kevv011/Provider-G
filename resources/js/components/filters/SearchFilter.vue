<script setup lang="ts">
import { Search } from '@lucide/vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

withDefaults(
    defineProps<{
        id: string;
        placeholder: string;
        label?: string;
    }>(),
    { label: 'Buscar' },
);

const model = defineModel<string>({ required: true });
</script>

<template>
    <div class="grid w-full gap-2 sm:w-72">
        <Label :for="id">{{ label }}</Label>
        <div class="relative">
            <Search
                class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                aria-hidden="true"
            />
            <Input
                :id="id"
                v-model="model"
                type="search"
                autocomplete="off"
                spellcheck="false"
                class="pl-9"
                :placeholder="placeholder"
            />
        </div>
    </div>
</template>
