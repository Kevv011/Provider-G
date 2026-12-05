<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { FileSearch } from '@lucide/vue';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import PageHeader from '@/components/PageHeader.vue';
import SubmitButton from '@/components/SubmitButton.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index, preview } from '@/routes/reports';
import type { OrganizationalUnit } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Reportes', href: index() }],
    },
});

const props = defineProps<{
    defaults: {
        date_from: string;
        date_to: string;
        organizational_unit_ids: number[];
        include_drafts: boolean;
    };
    canSelectUnits: boolean;
    organizationalUnits: OrganizationalUnit[];
    userOrganizationalUnit: OrganizationalUnit | null;
}>();

const form = useForm({
    date_from: props.defaults.date_from,
    date_to: props.defaults.date_to,
    organizational_unit_ids: [...props.defaults.organizational_unit_ids],
    include_drafts: props.defaults.include_drafts,
});

// Ej.: "DPC (Dirección de Política Comercial)".
const unitLabel = (unit: OrganizationalUnit): string =>
    unit.code ? `${unit.code} (${unit.name})` : unit.name;

const isSelected = (id: number): boolean =>
    form.organizational_unit_ids.includes(id);

const toggleUnit = (id: number, checked: boolean | 'indeterminate'): void => {
    form.organizational_unit_ids =
        checked === true
            ? [...new Set([...form.organizational_unit_ids, id])]
            : form.organizational_unit_ids.filter((unitId) => unitId !== id);
};

const allState = computed<boolean | 'indeterminate'>(() => {
    const selected = form.organizational_unit_ids.length;

    if (selected === 0) {
        return false;
    }

    return selected === props.organizationalUnits.length
        ? true
        : 'indeterminate';
});

const toggleAll = (checked: boolean | 'indeterminate'): void => {
    form.organizational_unit_ids =
        checked === true
            ? props.organizationalUnits.map((unit) => unit.id)
            : [];
};

const unitsError = computed(
    () =>
        form.errors.organizational_unit_ids ??
        Object.entries(form.errors).find(([key]) =>
            key.startsWith('organizational_unit_ids.'),
        )?.[1],
);

const submit = (): void => {
    form.transform((data) => ({
        ...data,
        include_drafts: data.include_drafts ? 1 : 0,
    })).get(preview.url());
};
</script>

<template>
    <Head title="Reportes" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Reporte de planes de compra"
            description="Costo total por año fiscal, por unidad y por producto. Revisa la vista previa antes de descargar el PDF."
        />

        <form class="max-w-3xl space-y-6" @submit.prevent="submit">
            <Card>
                <CardHeader>
                    <CardTitle class="text-base">Rango de fechas</CardTitle>
                    <p class="text-sm text-muted-foreground">
                        Se incluyen los planes registrados entre ambas fechas.
                    </p>
                </CardHeader>
                <CardContent class="grid gap-4 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="date_from">Desde</Label>
                        <Input
                            id="date_from"
                            v-model="form.date_from"
                            type="date"
                            required
                            :max="form.date_to || undefined"
                            :aria-invalid="!!form.errors.date_from"
                        />
                        <InputError :message="form.errors.date_from" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="date_to">Hasta</Label>
                        <Input
                            id="date_to"
                            v-model="form.date_to"
                            type="date"
                            required
                            :min="form.date_from || undefined"
                            :aria-invalid="!!form.errors.date_to"
                        />
                        <InputError :message="form.errors.date_to" />
                    </div>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle class="text-base"
                        >Unidades organizativas</CardTitle
                    >
                    <p
                        v-if="canSelectUnits"
                        class="text-sm text-muted-foreground"
                    >
                        Selecciona una o más unidades.
                    </p>
                </CardHeader>
                <CardContent class="space-y-4">
                    <template v-if="canSelectUnits">
                        <div class="flex items-center gap-3">
                            <Checkbox
                                id="units-all"
                                :model-value="allState"
                                @update:model-value="toggleAll"
                            />
                            <Label for="units-all">Todas las unidades</Label>
                        </div>
                        <ul class="grid gap-3 border-t pt-4 sm:grid-cols-2">
                            <li
                                v-for="unit in organizationalUnits"
                                :key="unit.id"
                                class="flex items-start gap-3"
                            >
                                <Checkbox
                                    :id="`unit-${unit.id}`"
                                    class="mt-0.5"
                                    :model-value="isSelected(unit.id)"
                                    @update:model-value="
                                        (checked) =>
                                            toggleUnit(unit.id, checked)
                                    "
                                />
                                <Label
                                    :for="`unit-${unit.id}`"
                                    class="font-normal text-pretty"
                                    >{{ unitLabel(unit) }}</Label
                                >
                            </li>
                        </ul>
                    </template>
                    <p v-else class="rounded-md bg-muted px-3 py-2 text-sm">
                        {{
                            userOrganizationalUnit
                                ? unitLabel(userOrganizationalUnit)
                                : 'Sin unidad asignada'
                        }}
                    </p>
                    <InputError :message="unitsError" />
                </CardContent>
            </Card>

            <div class="flex items-center gap-3">
                <Checkbox id="include_drafts" v-model="form.include_drafts" />
                <Label for="include_drafts" class="font-normal">
                    Incluir planes en borrador
                    <span class="text-muted-foreground"
                        >(por defecto solo enviados y entregados)</span
                    >
                </Label>
            </div>

            <SubmitButton :processing="form.processing">
                <FileSearch aria-hidden="true" />
                Generar vista previa
            </SubmitButton>
        </form>
    </div>
</template>
