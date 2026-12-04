<?php

namespace App\Enums;

enum PermissionName: string
{
    case ViewOrganizationalUnits = 'organizational_units.view';
    case ManageOrganizationalUnits = 'organizational_units.manage';
    case ViewProducts = 'products.view';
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
            self::ViewOrganizationalUnits => 'Ver unidades organizativas',
            self::ManageOrganizationalUnits => 'Gestionar unidades organizativas',
            self::ViewProducts => 'Ver productos',
            self::ManageProducts => 'Gestionar productos',
            self::ViewAllPurchasePlans => 'Ver planes de todas las unidades',
            self::ManageOwnPurchasePlans => 'Gestionar planes de su unidad',
            self::SubmitPurchasePlans => 'Enviar planes de compra',
            self::ViewReports => 'Ver reportes',
            self::ManageUsers => 'Gestionar usuarios',
            self::ViewActivityLog => 'Ver auditoría',
        };
    }

    /**
     * Todos los valores, para superadmin en el frontend.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
