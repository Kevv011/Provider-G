<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    Building2,
    ClipboardList,
    KeyRound,
    LayoutGrid,
    Package,
    ShieldCheck,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { useHasPermission } from '@/composables/useHasPermission';
import { Permission } from '@/lib/permissions';
import { dashboard } from '@/routes';
import { index as organizationalUnitsIndex } from '@/routes/organizational-units';
import { index as permissionsIndex } from '@/routes/permissions';
import { index as productsIndex } from '@/routes/products';
import { index as purchasePlansIndex } from '@/routes/purchase-plans';
import { index as rolesIndex } from '@/routes/roles';
import { index as usersIndex } from '@/routes/users';
import type { NavGroup } from '@/types';

const { hasAnyPermission } = useHasPermission();

// Layout único: cada ítem declara los permisos que lo hacen visible.
const navGroups: NavGroup[] = [
    {
        label: 'General',
        items: [{ title: 'Inicio', href: dashboard(), icon: LayoutGrid }],
    },
    {
        label: 'Planificación',
        items: [
            {
                title: 'Planes de compra',
                href: purchasePlansIndex(),
                icon: ClipboardList,
                permissions: [
                    Permission.ViewAllPurchasePlans,
                    Permission.ManageOwnPurchasePlans,
                ],
            },
        ],
    },
    {
        label: 'Catálogos',
        items: [
            {
                title: 'Productos',
                href: productsIndex(),
                icon: Package,
                permissions: [Permission.ViewProducts],
            },
            {
                title: 'Unidades organizativas',
                href: organizationalUnitsIndex(),
                icon: Building2,
                permissions: [Permission.ViewOrganizationalUnits],
            },
        ],
    },
    {
        label: 'Administración',
        items: [
            {
                title: 'Usuarios',
                href: usersIndex(),
                icon: Users,
                permissions: [Permission.ViewUsers],
            },
            {
                title: 'Roles',
                href: rolesIndex(),
                icon: ShieldCheck,
                permissions: [Permission.ViewRoles],
            },
            {
                title: 'Permisos',
                href: permissionsIndex(),
                icon: KeyRound,
                permissions: [Permission.ViewPermissions],
            },
        ],
    },
];

const visibleGroups = computed(() =>
    navGroups
        .map((group) => ({
            ...group,
            items: group.items.filter(
                (item) =>
                    !item.permissions || hasAnyPermission(item.permissions),
            ),
        }))
        .filter((group) => group.items.length > 0),
);
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain
                v-for="group in visibleGroups"
                :key="group.label"
                :label="group.label"
                :items="group.items"
            />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
