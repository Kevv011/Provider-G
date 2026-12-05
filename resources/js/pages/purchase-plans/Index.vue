<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ChevronRight, PackageCheck, Plus } from '@lucide/vue';
import { computed } from 'vue';
import ConfirmAction from '@/components/ConfirmAction.vue';
import SelectFilter from '@/components/filters/SelectFilter.vue';
import TableFilters from '@/components/filters/TableFilters.vue';
import PageHeader from '@/components/PageHeader.vue';
import Pagination from '@/components/Pagination.vue';
import PlanStatusBadge from '@/components/purchase-plans/PlanStatusBadge.vue';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import {
    Table,
    TableBody,
    TableCell,
    TableEmpty,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { useFormatters } from '@/composables/useFormatters';
import { useHasPermission } from '@/composables/useHasPermission';
import { useTableFilters } from '@/composables/useTableFilters';
import { Permission } from '@/lib/permissions';
import { create, deliver, index, show } from '@/routes/purchase-plans';
import type {
    Option,
    OrganizationalUnit,
    Paginated,
    PurchasePlan,
} from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Planes de compra', href: index() }],
    },
});

const props = defineProps<{
    purchasePlans: Paginated<PurchasePlan>;
    filters: {
        fiscal_year: number | null;
        organizational_unit_id: number | null;
        status: string | null;
    };
    fiscalYears: number[];
    statuses: Option[];
    organizationalUnits: OrganizationalUnit[];
}>();

const { formatCurrency, formatNumber } = useFormatters();
const { hasPermission } = useHasPermission();
const canCreate = hasPermission(Permission.ManageOwnPurchasePlans);
const canDeliver = hasPermission(Permission.DeliverPurchasePlans);

const { filters, hasActiveFilters, reset } = useTableFilters(
    index.url(),
    props.filters,
);

const yearOptions = computed(() =>
    props.fiscalYears.map((year) => ({ value: year, label: String(year) })),
);

// Filtro por unidad solo para quien ve todos los planes.
const unitOptions = computed(() =>
    props.organizationalUnits.map((unit) => ({
        value: unit.id,
        label: unit.name,
    })),
);
</script>

<template>
    <Head title="Planes de compra" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Planes de compra"
            description="Necesidades de compra reportadas por unidad organizativa y ejercicio fiscal."
        >
            <template v-if="canCreate" #actions>
                <Button as-child>
                    <Link :href="create()">
                        <Plus aria-hidden="true" />
                        Nuevo plan
                    </Link>
                </Button>
            </template>
        </PageHeader>

        <TableFilters :active="hasActiveFilters" @reset="reset">
            <SelectFilter
                id="filter-year"
                v-model="filters.fiscal_year"
                label="Año fiscal"
                :options="yearOptions"
                trigger-class="sm:w-36"
            />
            <SelectFilter
                v-if="unitOptions.length > 0"
                id="filter-unit"
                v-model="filters.organizational_unit_id"
                label="Unidad organizativa"
                all-label="Todas"
                :options="unitOptions"
                trigger-class="sm:w-72"
            />
            <SelectFilter
                id="filter-status"
                v-model="filters.status"
                label="Estado"
                :options="statuses"
                trigger-class="sm:w-40"
            />
        </TableFilters>

        <Card class="gap-0 overflow-hidden py-0">
            <div class="overflow-x-auto">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead class="pl-4">Año</TableHead>
                            <TableHead>Unidad organizativa</TableHead>
                            <TableHead>Estado</TableHead>
                            <TableHead class="hidden text-right md:table-cell"
                                >Productos</TableHead
                            >
                            <TableHead class="text-right"
                                >Costo total</TableHead
                            >
                            <TableHead class="w-20 pr-4"
                                ><span class="sr-only"
                                    >Acciones</span
                                ></TableHead
                            >
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <!-- Entregados: resaltados y al final de la lista. -->
                        <TableRow
                            v-for="plan in purchasePlans.data"
                            :key="plan.id"
                            :class="
                                plan.status.value === 'delivered'
                                    ? 'bg-success/10 hover:bg-success/15'
                                    : ''
                            "
                        >
                            <TableCell class="pl-4 font-medium tabular-nums">{{
                                plan.fiscal_year
                            }}</TableCell>
                            <TableCell
                                class="max-w-40 truncate sm:max-w-96"
                                :title="plan.organizational_unit?.name"
                            >
                                {{ plan.organizational_unit?.name }}
                            </TableCell>
                            <TableCell
                                ><PlanStatusBadge :status="plan.status"
                            /></TableCell>
                            <TableCell
                                class="hidden text-right tabular-nums md:table-cell"
                                >{{ formatNumber(plan.items_count) }}</TableCell
                            >
                            <TableCell
                                class="text-right font-medium tabular-nums"
                            >
                                {{ formatCurrency(plan.total_amount) }}
                            </TableCell>
                            <TableCell class="pr-4">
                                <div class="flex justify-end gap-1">
                                    <ConfirmAction
                                        v-if="
                                            canDeliver &&
                                            plan.status.value === 'submitted'
                                        "
                                        :url="deliver.url(plan.id)"
                                        :title="`¿Marcar como entregado el plan ${plan.fiscal_year} de ${plan.organizational_unit?.name}?`"
                                        description="El plan pasará al final del listado como entregado."
                                        confirm-label="Marcar como entregado"
                                    >
                                        <Button
                                            variant="ghost"
                                            size="icon-sm"
                                            :aria-label="`Marcar como entregado el plan ${plan.fiscal_year} de ${plan.organizational_unit?.name}`"
                                            title="Marcar como entregado"
                                        >
                                            <PackageCheck aria-hidden="true" />
                                        </Button>
                                    </ConfirmAction>
                                    <Button
                                        variant="ghost"
                                        size="icon-sm"
                                        as-child
                                    >
                                        <Link
                                            :href="show(plan.id)"
                                            :aria-label="`Ver plan ${plan.fiscal_year} de ${plan.organizational_unit?.name}`"
                                        >
                                            <ChevronRight aria-hidden="true" />
                                        </Link>
                                    </Button>
                                </div>
                            </TableCell>
                        </TableRow>
                        <TableEmpty
                            v-if="purchasePlans.data.length === 0"
                            :colspan="6"
                        >
                            <div class="flex flex-col items-center gap-3">
                                <span class="text-muted-foreground">{{
                                    hasActiveFilters
                                        ? 'Ningún plan coincide con los filtros.'
                                        : 'Aún no hay planes de compra.'
                                }}</span>
                                <Button
                                    v-if="canCreate && !hasActiveFilters"
                                    variant="outline"
                                    size="sm"
                                    as-child
                                >
                                    <Link :href="create()"
                                        >Crea el primero</Link
                                    >
                                </Button>
                            </div>
                        </TableEmpty>
                    </TableBody>
                </Table>
            </div>
        </Card>

        <Pagination :meta="purchasePlans.meta" />
    </div>
</template>
