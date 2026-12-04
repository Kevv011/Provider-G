import type { InertiaLinkProps } from '@inertiajs/vue3';
import type { LucideIcon } from '@lucide/vue';
import type { PermissionValue } from '@/lib/permissions';

export type BreadcrumbItem = {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
};

export type NavItem = {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
    icon?: LucideIcon;
    isActive?: boolean;
    // Visible si el usuario tiene alguno de estos permisos.
    permissions?: PermissionValue[];
};

export type NavGroup = {
    label: string;
    items: NavItem[];
};
