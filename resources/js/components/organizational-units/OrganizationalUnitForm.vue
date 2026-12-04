<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import SubmitButton from '@/components/SubmitButton.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index, store, update } from '@/routes/organizational-units';
import type { OrganizationalUnit } from '@/types';

const props = defineProps<{
    organizationalUnit?: OrganizationalUnit;
}>();

const form = useForm({
    name: props.organizationalUnit?.name ?? '',
    code: props.organizationalUnit?.code ?? '',
    is_active: props.organizationalUnit?.is_active ?? true,
});

const submit = (): void => {
    if (props.organizationalUnit) {
        form.submit(update(props.organizationalUnit.id));

        return;
    }

    form.submit(store());
};
</script>

<template>
    <form class="max-w-2xl space-y-6" @submit.prevent="submit">
        <div class="grid gap-2">
            <Label for="name">Nombre</Label>
            <Input
                id="name"
                v-model="form.name"
                required
                autocomplete="off"
                placeholder="Ej.: Dirección de Política Comercial…"
                :aria-invalid="!!form.errors.name"
            />
            <InputError :message="form.errors.name" />
        </div>

        <div class="grid max-w-xs gap-2">
            <Label for="code">Código</Label>
            <!-- Se guarda en mayúsculas; aquí solo se muestra así. -->
            <Input
                id="code"
                v-model="form.code"
                autocomplete="off"
                placeholder="Ej.: DPC…"
                class="uppercase"
                translate="no"
                :aria-invalid="!!form.errors.code"
            />
            <InputError :message="form.errors.code" />
        </div>

        <div class="flex items-center gap-3">
            <Checkbox id="is_active" v-model="form.is_active" />
            <Label for="is_active" class="font-normal">
                Unidad activa para reportar planes de compra
            </Label>
        </div>

        <div class="flex items-center gap-3">
            <SubmitButton :processing="form.processing">
                {{ organizationalUnit ? 'Guardar cambios' : 'Crear unidad' }}
            </SubmitButton>
            <Button variant="ghost" as-child>
                <Link :href="index()">Cancelar</Link>
            </Button>
        </div>
    </form>
</template>
