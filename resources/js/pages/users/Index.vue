<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Pencil, Plus } from '@lucide/vue';
import { computed } from 'vue';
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
import { useHasPermission } from '@/composables/useHasPermission';
import { useTableFilters } from '@/composables/useTableFilters';
import { Permission } from '@/lib/permissions';
import { create, destroy, edit, index } from '@/routes/users';
import type {
    Option,
    OrganizationalUnit,
    Paginated,
    UserAccount,
} from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Usuarios', href: index() }],
    },
});

const props = defineProps<{
    users: Paginated<UserAccount>;
    filters: {
        search: string;
        role: string | null;
        organizational_unit_id: number | null;
    };
    roles: Option[];
    organizationalUnits: OrganizationalUnit[];
}>();

const SUPERADMIN = 'superadmin';

const page = usePage();
const { hasPermission } = useHasPermission();
const canManage = hasPermission(Permission.ManageUsers);
const isSuperadmin = computed(() => page.props.auth.roles.includes(SUPERADMIN));

const { filters, hasActiveFilters, reset } = useTableFilters(
    index.url(),
    props.filters,
);

const unitOptions = computed(() =>
    props.organizationalUnits.map((unit) => ({
        value: unit.id,
        label: unit.name,
    })),
);

// Solo un superadmin gestiona a otro superadmin.
const canManageUser = (user: UserAccount): boolean =>
    canManage &&
    (isSuperadmin.value ||
        !user.roles?.some((role) => role.value === SUPERADMIN));

const isCurrentUser = (user: UserAccount): boolean =>
    user.id === page.props.auth.user.id;
</script>

<template>
    <Head title="Usuarios" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Usuarios"
            description="Cuentas con acceso al sistema, su rol y la unidad para la que reportan."
        >
            <template v-if="canManage" #actions>
                <Button as-child>
                    <Link :href="create()">
                        <Plus aria-hidden="true" />
                        Nuevo usuario
                    </Link>
                </Button>
            </template>
        </PageHeader>

        <TableFilters :active="hasActiveFilters" @reset="reset">
            <SearchFilter
                id="filter-search"
                v-model="filters.search"
                placeholder="Nombre o correo…"
            />
            <SelectFilter
                id="filter-role"
                v-model="filters.role"
                label="Rol"
                :options="roles"
                trigger-class="sm:w-56"
            />
            <SelectFilter
                id="filter-unit"
                v-model="filters.organizational_unit_id"
                label="Unidad organizativa"
                all-label="Todas"
                :options="unitOptions"
                trigger-class="sm:w-72"
            />
        </TableFilters>

        <Card class="gap-0 overflow-hidden py-0">
            <div class="overflow-x-auto">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead class="pl-4">Nombre</TableHead>
                            <TableHead class="hidden md:table-cell"
                                >Correo electrónico</TableHead
                            >
                            <TableHead>Rol</TableHead>
                            <TableHead class="hidden lg:table-cell"
                                >Unidad organizativa</TableHead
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
                        <TableRow v-for="user in users.data" :key="user.id">
                            <TableCell
                                class="max-w-48 truncate pl-4 font-medium sm:max-w-72"
                                :title="user.name"
                            >
                                {{ user.name }}
                                <span
                                    v-if="isCurrentUser(user)"
                                    class="font-normal text-muted-foreground"
                                    >(tú)</span
                                >
                                <!-- En móvil el correo va bajo el nombre. -->
                                <span
                                    class="block truncate text-xs font-normal text-muted-foreground md:hidden"
                                    >{{ user.email }}</span
                                >
                            </TableCell>
                            <TableCell
                                class="hidden max-w-72 truncate md:table-cell"
                                :title="user.email"
                                >{{ user.email }}</TableCell
                            >
                            <TableCell>
                                <div class="flex flex-wrap gap-1">
                                    <Badge
                                        v-for="role in user.roles"
                                        :key="role.value"
                                        variant="secondary"
                                        >{{ role.label }}</Badge
                                    >
                                    <span
                                        v-if="!user.roles?.length"
                                        class="text-muted-foreground"
                                        >Sin rol</span
                                    >
                                </div>
                            </TableCell>
                            <TableCell
                                class="hidden max-w-72 truncate lg:table-cell"
                                :title="user.organizational_unit?.name"
                            >
                                {{ user.organizational_unit?.name ?? '—' }}
                            </TableCell>
                            <TableCell v-if="canManage" class="pr-4">
                                <div
                                    v-if="canManageUser(user)"
                                    class="flex justify-end gap-1"
                                >
                                    <Button
                                        variant="ghost"
                                        size="icon-sm"
                                        as-child
                                    >
                                        <Link
                                            :href="edit(user.id)"
                                            :aria-label="`Editar ${user.name}`"
                                        >
                                            <Pencil aria-hidden="true" />
                                        </Link>
                                    </Button>
                                    <ConfirmDelete
                                        v-if="!isCurrentUser(user)"
                                        :action="destroy(user.id)"
                                        :title="`¿Eliminar a ${user.name}?`"
                                        description="La cuenta dejará de tener acceso. No se puede eliminar si creó planes de compra."
                                        confirm-label="Eliminar usuario"
                                        :trigger-label="`Eliminar ${user.name}`"
                                    />
                                </div>
                            </TableCell>
                        </TableRow>
                        <TableEmpty
                            v-if="users.data.length === 0"
                            :colspan="canManage ? 5 : 4"
                        >
                            <span class="text-muted-foreground">{{
                                hasActiveFilters
                                    ? 'Ningún usuario coincide con los filtros.'
                                    : 'Aún no hay usuarios.'
                            }}</span>
                        </TableEmpty>
                    </TableBody>
                </Table>
            </div>
        </Card>

        <Pagination :meta="users.meta" />
    </div>
</template>
