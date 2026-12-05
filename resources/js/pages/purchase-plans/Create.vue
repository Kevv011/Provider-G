<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PageHeader from '@/components/PageHeader.vue';
import SubmitButton from '@/components/SubmitButton.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { create, index, store } from '@/routes/purchase-plans';
import type { OrganizationalUnit } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Planes de compra', href: index() },
            { title: 'Nuevo plan', href: create() },
        ],
    },
});

const props = defineProps<{
    fiscalYears: number[];
    defaultFiscalYear: number;
    userOrganizationalUnit: OrganizationalUnit | null;
    organizationalUnits: OrganizationalUnit[];
}>();

const form = useForm({
    fiscal_year: props.defaultFiscalYear,
    // El backend fija la unidad del usuario; solo superadmin la elige.
    organizational_unit_id:
        props.userOrganizationalUnit?.id ?? (null as number | null),
});

// Ej.: "DPC (Dirección de Política Comercial)".
const unitLabel = (unit: OrganizationalUnit): string =>
    unit.code ? `${unit.code} (${unit.name})` : unit.name;

const submit = (): void => {
    form.submit(store());
};
</script>

<template>
    <Head title="Nuevo plan de compra" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Nuevo plan de compra"
            description="Crea el plan del ejercicio fiscal (hasta tres años adelante) y luego agrega los productos que necesita tu unidad."
        />

        <form class="max-w-2xl space-y-6" @submit.prevent="submit">
            <div class="grid gap-2">
                <span v-if="userOrganizationalUnit" class="text-sm font-medium"
                    >Unidad organizativa</span
                >
                <p
                    v-if="userOrganizationalUnit"
                    class="rounded-md bg-muted px-3 py-2 text-sm"
                >
                    {{ unitLabel(userOrganizationalUnit) }}
                </p>
                <template v-else>
                    <Label for="organizational_unit_id"
                        >Unidad organizativa</Label
                    >
                    <Select v-model="form.organizational_unit_id">
                        <SelectTrigger
                            id="organizational_unit_id"
                            class="w-full"
                            :aria-invalid="!!form.errors.organizational_unit_id"
                        >
                            <SelectValue placeholder="Selecciona una unidad…" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="unit in organizationalUnits"
                                :key="unit.id"
                                :value="unit.id"
                            >
                                {{ unitLabel(unit) }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </template>
                <InputError :message="form.errors.organizational_unit_id" />
            </div>

            <div class="grid max-w-xs gap-2">
                <Label for="fiscal_year">Año del plan</Label>
                <Select v-model="form.fiscal_year">
                    <SelectTrigger
                        id="fiscal_year"
                        class="w-full"
                        :aria-invalid="!!form.errors.fiscal_year"
                    >
                        <SelectValue />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem
                            v-for="year in fiscalYears"
                            :key="year"
                            :value="year"
                        >
                            {{ year }}
                        </SelectItem>
                    </SelectContent>
                </Select>
                <InputError :message="form.errors.fiscal_year" />
            </div>

            <div class="flex items-center gap-3">
                <SubmitButton :processing="form.processing"
                    >Crear plan</SubmitButton
                >
                <Button variant="ghost" as-child>
                    <Link :href="index()">Cancelar</Link>
                </Button>
            </div>
        </form>
    </div>
</template>
