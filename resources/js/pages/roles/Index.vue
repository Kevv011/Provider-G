<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { KeyRound, Pencil, Plus } from '@lucide/vue';
import ConfirmDelete from '@/components/ConfirmDelete.vue';
import SearchFilter from '@/components/filters/SearchFilter.vue';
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
import { create, destroy, edit, index } from '@/routes/roles';
import { edit as editPermissions } from '@/routes/roles/permissions';
import type { Paginated, Role } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Roles', href: index() }],
    },
});

const props = defineProps<{
    roles: Paginated<Role>;
    filters: { search: string };
}>();

const { formatNumber } = useFormatters();
const { hasPermission } = useHasPermission();
const canManage = hasPermission(Permission.ManageRoles);

const { filters, hasActiveFilters, reset } = useTableFilters(
    index.url(),
    props.filters,
);
</script>

<template>
    <Head title="Roles" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Roles"
            description="Agrupan permisos para asignarlos a los usuarios."
        >
            <template v-if="canManage" #actions>
                <Button as-child>
                    <Link :href="create()">
                        <Plus aria-hidden="true" />
                        Nuevo rol
                    </Link>
                </Button>
            </template>
        </PageHeader>

        <TableFilters :active="hasActiveFilters" @reset="reset">
            <SearchFilter
                id="filter-search"
                v-model="filters.search"
                placeholder="Nombre del rol…"
            />
        </TableFilters>

        <Card class="gap-0 overflow-hidden py-0">
            <div class="overflow-x-auto">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead class="pl-4">Rol</TableHead>
                            <TableHead class="hidden text-right sm:table-cell"
                                >Usuarios</TableHead
                            >
                            <TableHead class="text-right">Permisos</TableHead>
                            <TableHead
                                v-if="canManage"
                                class="w-32 pr-4 text-right"
                            >
                                <span class="sr-only">Acciones</span>
                            </TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="role in roles.data" :key="role.id">
                            <TableCell class="pl-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-medium">{{
                                        role.label
                                    }}</span>
                                    <Badge
                                        v-if="role.is_system"
                                        variant="outline"
                                        >Sistema</Badge
                                    >
                                </div>
                                <span
                                    class="font-mono text-xs text-muted-foreground"
                                    translate="no"
                                    >{{ role.name }}</span
                                >
                            </TableCell>
                            <TableCell
                                class="hidden text-right tabular-nums sm:table-cell"
                                >{{ formatNumber(role.users_count) }}</TableCell
                            >
                            <TableCell class="text-right tabular-nums">
                                {{
                                    role.is_superadmin
                                        ? 'Todos'
                                        : formatNumber(role.permissions_count)
                                }}
                            </TableCell>
                            <TableCell v-if="canManage" class="pr-4">
                                <div class="flex justify-end gap-1">
                                    <Button
                                        v-if="!role.is_superadmin"
                                        variant="ghost"
                                        size="icon-sm"
                                        as-child
                                    >
                                        <Link
                                            :href="editPermissions(role.id)"
                                            :aria-label="`Permisos de ${role.label}`"
                                            :title="`Permisos de ${role.label}`"
                                        >
                                            <KeyRound aria-hidden="true" />
                                        </Link>
                                    </Button>
                                    <Button
                                        v-if="!role.is_system"
                                        variant="ghost"
                                        size="icon-sm"
                                        as-child
                                    >
                                        <Link
                                            :href="edit(role.id)"
                                            :aria-label="`Editar ${role.label}`"
                                        >
                                            <Pencil aria-hidden="true" />
                                        </Link>
                                    </Button>
                                    <ConfirmDelete
                                        v-if="!role.is_system"
                                        :action="destroy(role.id)"
                                        :title="`¿Eliminar el rol ${role.label}?`"
                                        description="Solo se puede eliminar si no tiene usuarios asignados."
                                        confirm-label="Eliminar rol"
                                        :trigger-label="`Eliminar ${role.label}`"
                                    />
                                </div>
                            </TableCell>
                        </TableRow>
                        <TableEmpty
                            v-if="roles.data.length === 0"
                            :colspan="canManage ? 4 : 3"
                        >
                            <span class="text-muted-foreground">{{
                                hasActiveFilters
                                    ? 'Ningún rol coincide con la búsqueda.'
                                    : 'Aún no hay roles.'
                            }}</span>
                        </TableEmpty>
                    </TableBody>
                </Table>
            </div>
        </Card>

        <Pagination :meta="roles.meta" />
    </div>
</template>
