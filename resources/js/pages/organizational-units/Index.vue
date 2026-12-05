<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Pencil, Plus } from '@lucide/vue';
import ConfirmDelete from '@/components/ConfirmDelete.vue';
import SearchFilter from '@/components/filters/SearchFilter.vue';
import SelectFilter from '@/components/filters/SelectFilter.vue';
import TableFilters from '@/components/filters/TableFilters.vue';
import PageHeader from '@/components/PageHeader.vue';
import Pagination from '@/components/Pagination.vue';
import { Badge } from '@/components/ui/badge';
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
import { create, destroy, edit, index } from '@/routes/organizational-units';
import type { Option, OrganizationalUnit, Paginated } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Unidades organizativas', href: index() }],
    },
});

const props = defineProps<{
    organizationalUnits: Paginated<OrganizationalUnit>;
    filters: { search: string; status: string | null };
    statuses: Option[];
}>();

const { formatNumber } = useFormatters();
const { hasPermission } = useHasPermission();
const canManage = hasPermission(Permission.ManageOrganizationalUnits);

const { filters, hasActiveFilters, reset } = useTableFilters(
    index.url(),
    props.filters,
);
</script>

<template>
    <Head title="Unidades organizativas" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Unidades organizativas"
            description="Unidades que reportan sus necesidades de compra para el próximo ejercicio fiscal."
        >
            <template v-if="canManage" #actions>
                <Button as-child>
                    <Link :href="create()">
                        <Plus aria-hidden="true" />
                        Nueva unidad
                    </Link>
                </Button>
            </template>
        </PageHeader>

        <TableFilters :active="hasActiveFilters" @reset="reset">
            <SearchFilter
                id="filter-search"
                v-model="filters.search"
                placeholder="Nombre o código…"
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
                            <TableHead class="pl-4">Código</TableHead>
                            <TableHead>Nombre</TableHead>
                            <TableHead class="hidden text-right md:table-cell"
                                >Usuarios</TableHead
                            >
                            <TableHead class="hidden text-right md:table-cell"
                                >Planes</TableHead
                            >
                            <TableHead>Estado</TableHead>
                            <TableHead
                                v-if="canManage"
                                class="w-24 pr-4 text-right"
                            >
                                <span class="sr-only">Acciones</span>
                            </TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow
                            v-for="unit in organizationalUnits.data"
                            :key="unit.id"
                        >
                            <TableCell
                                class="pl-4 font-mono text-sm"
                                translate="no"
                            >
                                {{ unit.code ?? '—' }}
                            </TableCell>
                            <TableCell
                                class="max-w-48 truncate font-medium sm:max-w-96"
                                :title="unit.name"
                            >
                                {{ unit.name }}
                            </TableCell>
                            <TableCell
                                class="hidden text-right tabular-nums md:table-cell"
                            >
                                {{ formatNumber(unit.users_count) }}
                            </TableCell>
                            <TableCell
                                class="hidden text-right tabular-nums md:table-cell"
                            >
                                {{ formatNumber(unit.purchase_plans_count) }}
                            </TableCell>
                            <TableCell>
                                <Badge
                                    :variant="
                                        unit.is_active ? 'secondary' : 'outline'
                                    "
                                >
                                    {{ unit.is_active ? 'Activa' : 'Inactiva' }}
                                </Badge>
                            </TableCell>
                            <TableCell v-if="canManage" class="pr-4">
                                <div class="flex justify-end gap-1">
                                    <Button
                                        variant="ghost"
                                        size="icon-sm"
                                        as-child
                                    >
                                        <Link
                                            :href="edit(unit.id)"
                                            :aria-label="`Editar ${unit.name}`"
                                        >
                                            <Pencil aria-hidden="true" />
                                        </Link>
                                    </Button>
                                    <ConfirmDelete
                                        :action="destroy(unit.id)"
                                        :title="`¿Eliminar ${unit.name}?`"
                                        description="La unidad dejará de aparecer en los catálogos. Sus planes de compra se conservan."
                                        confirm-label="Eliminar unidad"
                                        :trigger-label="`Eliminar ${unit.name}`"
                                    />
                                </div>
                            </TableCell>
                        </TableRow>
                        <TableEmpty
                            v-if="organizationalUnits.data.length === 0"
                            :colspan="canManage ? 6 : 5"
                        >
                            <span class="text-muted-foreground">{{
                                hasActiveFilters
                                    ? 'Ninguna unidad coincide con los filtros.'
                                    : 'Aún no hay unidades organizativas.'
                            }}</span>
                        </TableEmpty>
                    </TableBody>
                </Table>
            </div>
        </Card>

        <Pagination :meta="organizationalUnits.meta" />
    </div>
</template>
