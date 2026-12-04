<?php

namespace App\Enums;

enum PermissionName: string
{
    case ManageOrganizationalUnits = 'organizational_units.manage';
    case ManageProducts = 'products.manage';
    case ViewAllPurchasePlans = 'purchase_plans.view_all';
    case ManageOwnPurchasePlans = 'purchase_plans.manage_own';
    case SubmitPurchasePlans = 'purchase_plans.submit';
    case ViewReports = 'reports.view';
    case ManageUsers = 'users.manage';
    case ViewActivityLog = 'activity_log.view';

    /**
     * Etiqueta para la interfaz.
     */
    public function label(): string
    {
        return match ($this) {
            self::ManageOrganizationalUnits => 'Gestionar unidades organizativas',
            self::ManageProducts => 'Gestionar productos',
            self::ViewAllPurchasePlans => 'Ver planes de todas las unidades',
            self::ManageOwnPurchasePlans => 'Gestionar planes de su unidad',
            self::SubmitPurchasePlans => 'Enviar planes de compra',
            self::ViewReports => 'Ver reportes',
            self::ManageUsers => 'Gestionar usuarios',
            self::ViewActivityLog => 'Ver auditoría',
        };
    }
}
