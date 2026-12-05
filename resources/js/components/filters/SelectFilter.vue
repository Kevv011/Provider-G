<script setup lang="ts">
import { computed } from 'vue';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

type Value = string | number;

const props = withDefaults(
    defineProps<{
        id: string;
        label: string;
        options: { value: Value; label: string }[];
        allLabel?: string;
        triggerClass?: string;
    }>(),
    { allLabel: 'Todos', triggerClass: 'sm:w-48' },
);

const model = defineModel<Value | null>({ required: true });

// reka-ui no admite value vacío: «todos» usa un centinela.
const ALL = '__all__';

const selected = computed({
    get: () => (model.value === null ? ALL : String(model.value)),
    set: (value: unknown) => {
        model.value =
            props.options.find((option) => String(option.value) === value)
                ?.value ?? null;
    },
});
</script>

<template>
    <div class="grid w-full gap-2 sm:w-auto">
        <Label :for="id">{{ label }}</Label>
        <Select v-model="selected">
            <SelectTrigger :id="id" :class="['w-full', triggerClass]">
                <SelectValue />
            </SelectTrigger>
            <SelectContent>
                <SelectItem :value="ALL">{{ allLabel }}</SelectItem>
                <SelectItem
                    v-for="option in options"
                    :key="option.value"
                    :value="String(option.value)"
                >
                    {{ option.label }}
                </SelectItem>
            </SelectContent>
        </Select>
    </div>
</template>
