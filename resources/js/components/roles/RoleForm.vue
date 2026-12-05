<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import SubmitButton from '@/components/SubmitButton.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index, store, update } from '@/routes/roles';
import type { Role } from '@/types';

const props = defineProps<{
    role?: Role;
}>();

const form = useForm({
    name: props.role?.name ?? '',
});

const submit = (): void => {
    if (props.role) {
        form.submit(update(props.role.id));

        return;
    }

    form.submit(store());
};
</script>

<template>
    <form class="max-w-2xl space-y-6" @submit.prevent="submit">
        <div class="grid max-w-sm gap-2">
            <Label for="name">Nombre interno</Label>
            <Input
                id="name"
                v-model="form.name"
                required
                autocomplete="off"
                spellcheck="false"
                translate="no"
                placeholder="Ej.: auditor_interno…"
                class="font-mono"
                :disabled="role?.is_system"
                :aria-invalid="!!form.errors.name"
                aria-describedby="name-hint"
            />
            <p id="name-hint" class="text-sm text-muted-foreground">
                {{
                    role?.is_system
                        ? 'Es un rol del sistema: su nombre no se puede cambiar.'
                        : 'En minúsculas y con guion bajo; se muestra como título en la interfaz.'
                }}
            </p>
            <InputError :message="form.errors.name" />
        </div>

        <div class="flex items-center gap-3">
            <SubmitButton v-if="!role?.is_system" :processing="form.processing">
                {{ role ? 'Guardar cambios' : 'Crear rol' }}
            </SubmitButton>
            <Button variant="ghost" as-child>
                <Link :href="index()">{{
                    role?.is_system ? 'Volver' : 'Cancelar'
                }}</Link>
            </Button>
        </div>
    </form>
</template>
