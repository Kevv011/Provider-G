// Espejo de App\Enums\PermissionName: mantener sincronizado.
export const Permission = {
    ViewOrganizationalUnits: 'organizational_units.view',
    ManageOrganizationalUnits: 'organizational_units.manage',
    ViewProducts: 'products.view',
    ManageProducts: 'products.manage',
    ViewAllPurchasePlans: 'purchase_plans.view_all',
    ManageOwnPurchasePlans: 'purchase_plans.manage_own',
    SubmitPurchasePlans: 'purchase_plans.submit',
    ViewReports: 'reports.view',
    ManageUsers: 'users.manage',
    ViewActivityLog: 'activity_log.view',
} as const;

export type PermissionValue = (typeof Permission)[keyof typeof Permission];
