// Espejo de App\Enums\PermissionName: mantener sincronizado.
export const Permission = {
    ViewOrganizationalUnits: 'organizational_units.view',
    ManageOrganizationalUnits: 'organizational_units.manage',
    ViewProducts: 'products.view',
    ManageProducts: 'products.manage',
    ViewAllPurchasePlans: 'purchase_plans.view_all',
    ManageOwnPurchasePlans: 'purchase_plans.manage_own',
    SubmitPurchasePlans: 'purchase_plans.submit',
    DeliverPurchasePlans: 'purchase_plans.deliver',
    ViewReports: 'reports.view',
    ViewUsers: 'users.view',
    ManageUsers: 'users.manage',
    ViewRoles: 'roles.view',
    ManageRoles: 'roles.manage',
    ViewPermissions: 'permissions.view',
    ManagePermissions: 'permissions.manage',
    ViewActivityLog: 'activity_log.view',
} as const;

export type PermissionValue = (typeof Permission)[keyof typeof Permission];
