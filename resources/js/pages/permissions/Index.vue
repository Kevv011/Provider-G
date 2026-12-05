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
import { create, destroy, edit, index } from '@/routes/permissions';
import type { Option, Paginated, PermissionItem } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Permisos', href: index() }],
    },
});

const props = defineProps<{
    permissions: Paginated<PermissionItem>;
    filters: { search: string; module: string | null };
    modules: Option[];
}>();

const { formatNumber } = useFormatters();
const { hasPermission } = useHasPermission();
const canManage = hasPermission(Permission.ManagePermissions);

const { filters, hasActiveFilters, reset } = useTableFilters(
    index.url(),
    props.filters,
);
</script>

<template>
    <Head title="Permisos" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Permisos"
            description="Acciones que se pueden asignar a los roles. Los del sistema los usa la aplicación y no se modifican."
        >
            <template v-if="canManage" #actions>
                <Button as-child>
                    <Link :href="create()">
                        <Plus aria-hidden="true" />
                        Nuevo permiso
                    </Link>
                </Button>
            </template>
        </PageHeader>

        <TableFilters :active="hasActiveFilters" @reset="reset">
            <SearchFilter
                id="filter-search"
                v-model="filters.search"
                placeholder="Nombre del permiso…"
            />
            <SelectFilter
                id="filter-module"
                v-model="filters.module"
                label="Módulo"
                :options="modules"
                trigger-class="sm:w-56"
            />
        </TableFilters>

        <Card class="gap-0 overflow-hidden py-0">
            <div class="overflow-x-auto">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead class="pl-4">Permiso</TableHead>
                            <TableHead class="hidden md:table-cell"
                                >Módulo</TableHead
                            >
                            <TableHead class="hidden text-right sm:table-cell"
                                >Roles</TableHead
                            >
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
                            v-for="permission in permissions.data"
                            :key="permission.id"
                        >
                            <TableCell class="pl-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-medium">{{
                                        permission.label
                                    }}</span>
                                    <Badge
                                        v-if="permission.is_system"
                                        variant="outline"
                                        >Sistema</Badge
                                    >
                                </div>
                                <span
                                    class="font-mono text-xs text-muted-foreground"
                                    translate="no"
                                    >{{ permission.name }}</span
                                >
                            </TableCell>
                            <TableCell class="hidden md:table-cell">{{
                                permission.module_label
                            }}</TableCell>
                            <TableCell
                                class="hidden text-right tabular-nums sm:table-cell"
                                >{{
                                    formatNumber(permission.roles_count)
                                }}</TableCell
                            >
                            <TableCell v-if="canManage" class="pr-4">
                                <div
                                    v-if="!permission.is_system"
                                    class="flex justify-end gap-1"
                                >
                                    <Button
                                        variant="ghost"
                                        size="icon-sm"
                                        as-child
                                    >
                                        <Link
                                            :href="edit(permission.id)"
                                            :aria-label="`Editar ${permission.name}`"
                                        >
                                            <Pencil aria-hidden="true" />
                                        </Link>
                                    </Button>
                                    <ConfirmDelete
                                        :action="destroy(permission.id)"
                                        :title="`¿Eliminar ${permission.name}?`"
                                        description="Se quitará de todos los roles que lo tienen."
                                        confirm-label="Eliminar permiso"
                                        :trigger-label="`Eliminar ${permission.name}`"
                                    />
                                </div>
                            </TableCell>
                        </TableRow>
                        <TableEmpty
                            v-if="permissions.data.length === 0"
                            :colspan="canManage ? 4 : 3"
                        >
                            <span class="text-muted-foreground">{{
                                hasActiveFilters
                                    ? 'Ningún permiso coincide con los filtros.'
                                    : 'Aún no hay permisos.'
                            }}</span>
                        </TableEmpty>
                    </TableBody>
                </Table>
            </div>
        </Card>

        <Pagination :meta="permissions.meta" />
    </div>
</template>
