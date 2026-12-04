<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ChevronRight, Plus } from '@lucide/vue';
import { computed } from 'vue';
import PageHeader from '@/components/PageHeader.vue';
import Pagination from '@/components/Pagination.vue';
import PlanStatusBadge from '@/components/purchase-plans/PlanStatusBadge.vue';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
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
import { Permission } from '@/lib/permissions';
import { create, index, show } from '@/routes/purchase-plans';
import type { OrganizationalUnit, Paginated, PurchasePlan } from '@/types';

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
    };
    fiscalYears: number[];
    organizationalUnits: OrganizationalUnit[];
}>();

const ALL = 'all';

const { formatCurrency, formatNumber } = useFormatters();
const { hasPermission } = useHasPermission();
const canCreate = hasPermission(Permission.ManageOwnPurchasePlans);
const showUnitFilter = computed(() => props.organizationalUnits.length > 0);

// Los filtros viven en la URL (frontend-design §7).
const applyFilters = (changes: Partial<typeof props.filters>): void => {
    const query = { ...props.filters, ...changes };

    router.get(
        index.url(),
        Object.fromEntries(
            Object.entries(query).filter(([, value]) => value !== null),
        ),
        { preserveState: true, preserveScroll: true, replace: true },
    );
};

const toFilterValue = (value: unknown): number | null =>
    value === ALL || value === null ? null : Number(value);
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

        <div class="flex flex-wrap items-end gap-4">
            <div class="grid gap-2">
                <Label for="filter-year">Año fiscal</Label>
                <Select
                    :model-value="filters.fiscal_year ?? ALL"
                    @update:model-value="
                        (value) =>
                            applyFilters({ fiscal_year: toFilterValue(value) })
                    "
                >
                    <SelectTrigger id="filter-year" class="w-40">
                        <SelectValue />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem :value="ALL">Todos</SelectItem>
                        <SelectItem
                            v-for="year in fiscalYears"
                            :key="year"
                            :value="year"
                        >
                            {{ year }}
                        </SelectItem>
                    </SelectContent>
                </Select>
            </div>

            <div v-if="showUnitFilter" class="grid gap-2">
                <Label for="filter-unit">Unidad organizativa</Label>
                <Select
                    :model-value="filters.organizational_unit_id ?? ALL"
                    @update:model-value="
                        (value) =>
                            applyFilters({
                                organizational_unit_id: toFilterValue(value),
                            })
                    "
                >
                    <SelectTrigger id="filter-unit" class="w-72 max-w-full">
                        <SelectValue />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem :value="ALL">Todas</SelectItem>
                        <SelectItem
                            v-for="unit in organizationalUnits"
                            :key="unit.id"
                            :value="unit.id"
                        >
                            {{ unit.name }}
                        </SelectItem>
                    </SelectContent>
                </Select>
            </div>
        </div>

        <Card class="gap-0 overflow-hidden py-0">
            <div class="overflow-x-auto">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead class="pl-4">Año</TableHead>
                            <TableHead>Unidad organizativa</TableHead>
                            <TableHead>Estado</TableHead>
                            <TableHead class="text-right">Productos</TableHead>
                            <TableHead class="text-right"
                                >Costo total</TableHead
                            >
                            <TableHead class="w-12 pr-4"
                                ><span class="sr-only">Ver</span></TableHead
                            >
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow
                            v-for="plan in purchasePlans.data"
                            :key="plan.id"
                        >
                            <TableCell class="pl-4 font-medium tabular-nums">{{
                                plan.fiscal_year
                            }}</TableCell>
                            <TableCell
                                class="max-w-96 truncate"
                                :title="plan.organizational_unit?.name"
                            >
                                {{ plan.organizational_unit?.name }}
                            </TableCell>
                            <TableCell
                                ><PlanStatusBadge :status="plan.status"
                            /></TableCell>
                            <TableCell class="text-right tabular-nums">{{
                                formatNumber(plan.items_count)
                            }}</TableCell>
                            <TableCell
                                class="text-right font-medium tabular-nums"
                            >
                                {{ formatCurrency(plan.total_amount) }}
                            </TableCell>
                            <TableCell class="pr-4">
                                <Button variant="ghost" size="icon-sm" as-child>
                                    <Link
                                        :href="show(plan.id)"
                                        :aria-label="`Ver plan ${plan.fiscal_year} de ${plan.organizational_unit?.name}`"
                                    >
                                        <ChevronRight aria-hidden="true" />
                                    </Link>
                                </Button>
                            </TableCell>
                        </TableRow>
                        <TableEmpty
                            v-if="purchasePlans.data.length === 0"
                            :colspan="6"
                        >
                            <div class="flex flex-col items-center gap-3">
                                <span class="text-muted-foreground"
                                    >Aún no hay planes de compra con estos
                                    filtros.</span
                                >
                                <Button
                                    v-if="canCreate"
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
