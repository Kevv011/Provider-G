import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { PermissionValue } from '@/lib/permissions';

// Consulta los permisos compartidos por HandleInertiaRequests (superadmin los recibe todos).
export function useHasPermission() {
    const page = usePage();

    const permissions = computed<PermissionValue[]>(
        () => page.props.auth?.permissions ?? [],
    );

    const hasPermission = (permission: PermissionValue): boolean =>
        permissions.value.includes(permission);

    const hasAnyPermission = (list: PermissionValue[]): boolean =>
        list.some(hasPermission);

    const hasAllPermissions = (list: PermissionValue[]): boolean =>
        list.every(hasPermission);

    return { permissions, hasPermission, hasAnyPermission, hasAllPermissions };
}
