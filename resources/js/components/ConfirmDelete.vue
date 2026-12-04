<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import type { RouteDefinition } from '@/wayfinder';
import { Trash2 } from '@lucide/vue';
import { ref } from 'vue';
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

const props = defineProps<{
    action: RouteDefinition<'delete'>;
    title: string;
    description: string;
    confirmLabel: string;
    // Texto accesible del botón ícono que abre el diálogo.
    triggerLabel: string;
}>();

const open = ref(false);
const processing = ref(false);

const confirm = (): void => {
    router.delete(props.action.url, {
        preserveScroll: true,
        onStart: () => (processing.value = true),
        onFinish: () => (processing.value = false),
        onSuccess: () => (open.value = false),
    });
};
</script>

<template>
    <Dialog v-model:open="open">
        <DialogTrigger as-child>
            <slot name="trigger">
                <Button
                    variant="ghost"
                    size="icon-sm"
                    :aria-label="triggerLabel"
                >
                    <Trash2 class="text-destructive" aria-hidden="true" />
                </Button>
            </slot>
        </DialogTrigger>
        <DialogContent class="overscroll-contain">
            <form class="space-y-6" @submit.prevent="confirm">
                <DialogHeader>
                    <DialogTitle class="text-balance">{{ title }}</DialogTitle>
                    <DialogDescription>{{ description }}</DialogDescription>
                </DialogHeader>
                <DialogFooter class="gap-2">
                    <DialogClose as-child>
                        <Button type="button" variant="secondary"
                            >Cancelar</Button
                        >
                    </DialogClose>
                    <SubmitButton
                        variant="destructive"
                        :processing="processing"
                    >
                        {{ confirmLabel }}
                    </SubmitButton>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
