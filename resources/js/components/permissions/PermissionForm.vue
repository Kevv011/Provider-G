<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import SubmitButton from '@/components/SubmitButton.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index, store, update } from '@/routes/permissions';
import type { PermissionItem } from '@/types';

const props = defineProps<{
    permission?: PermissionItem;
}>();

const form = useForm({
    name: props.permission?.name ?? '',
});

const submit = (): void => {
    if (props.permission) {
        form.submit(update(props.permission.id));

        return;
    }

    form.submit(store());
};
</script>

<template>
    <form class="max-w-2xl space-y-6" @submit.prevent="submit">
        <div class="grid max-w-sm gap-2">
            <Label for="name">Nombre</Label>
            <Input
                id="name"
                v-model="form.name"
                required
                autocomplete="off"
                spellcheck="false"
                translate="no"
                placeholder="Ej.: reports.export…"
                class="font-mono"
                :aria-invalid="!!form.errors.name"
                aria-describedby="name-hint"
            />
            <p id="name-hint" class="text-sm text-muted-foreground">
                Formato <code class="font-mono">modulo.accion</code>. El módulo
                agrupa el permiso al asignarlo a un rol.
            </p>
            <InputError :message="form.errors.name" />
        </div>

        <div class="flex items-center gap-3">
            <SubmitButton :processing="form.processing">
                {{ permission ? 'Guardar cambios' : 'Crear permiso' }}
            </SubmitButton>
            <Button variant="ghost" as-child>
                <Link :href="index()">Cancelar</Link>
            </Button>
        </div>
    </form>
</template>
