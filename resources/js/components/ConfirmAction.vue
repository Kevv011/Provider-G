<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import SubmitButton from '@/components/SubmitButton.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';

// Confirma una acción POST (enviar, entregar…). El disparador va en el slot.
const props = defineProps<{
    url: string;
    title: string;
    description: string;
    confirmLabel: string;
    // Clave de error de validación que se muestra en el diálogo.
    errorKey?: string;
}>();

const open = ref(false);
const processing = ref(false);
const error = ref<string>();

const confirm = (): void => {
    router.post(
        props.url,
        {},
        {
            preserveScroll: true,
            onStart: () => {
                processing.value = true;
                error.value = undefined;
            },
            onFinish: () => (processing.value = false),
            onSuccess: () => (open.value = false),
            onError: (errors) =>
                (error.value = props.errorKey
                    ? errors[props.errorKey]
                    : Object.values(errors)[0]),
        },
    );
};
</script>

<template>
    <Dialog v-model:open="open">
        <DialogTrigger as-child>
            <slot />
        </DialogTrigger>
        <DialogContent class="overscroll-contain">
            <form class="space-y-6" @submit.prevent="confirm">
                <DialogHeader>
                    <DialogTitle class="text-balance">{{ title }}</DialogTitle>
                    <DialogDescription class="text-pretty">{{
                        description
                    }}</DialogDescription>
                </DialogHeader>
                <InputError :message="error" />
                <DialogFooter class="gap-2">
                    <DialogClose as-child>
                        <Button type="button" variant="secondary"
                            >Cancelar</Button
                        >
                    </DialogClose>
                    <SubmitButton :processing="processing">{{
                        confirmLabel
                    }}</SubmitButton>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
