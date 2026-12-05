<?php

namespace App\Enums;

use Illuminate\Support\Str;

enum PermissionName: string
{
    case ViewOrganizationalUnits = 'organizational_units.view';
    case ManageOrganizationalUnits = 'organizational_units.manage';
    case ViewProducts = 'products.view';
    case ManageProducts = 'products.manage';
    case ViewAllPurchasePlans = 'purchase_plans.view_all';
    case ManageOwnPurchasePlans = 'purchase_plans.manage_own';
    case SubmitPurchasePlans = 'purchase_plans.submit';
    case DeliverPurchasePlans = 'purchase_plans.deliver';
    case ViewReports = 'reports.view';
    case ViewUsers = 'users.view';
    case ManageUsers = 'users.manage';
    case ViewRoles = 'roles.view';
    case ManageRoles = 'roles.manage';
    case ViewPermissions = 'permissions.view';
    case ManagePermissions = 'permissions.manage';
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
            self::DeliverPurchasePlans => 'Marcar planes como entregados',
            self::ViewReports => 'Generar reportes',
            self::ViewUsers => 'Ver usuarios',
            self::ManageUsers => 'Gestionar usuarios',
            self::ViewRoles => 'Ver roles',
            self::ManageRoles => 'Gestionar roles y sus permisos',
            self::ViewPermissions => 'Ver permisos',
            self::ManagePermissions => 'Gestionar permisos',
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

    /**
     * Etiqueta de cualquier permiso; los creados desde la interfaz usan su nombre.
     */
    public static function labelFor(string $name): string
    {
        return self::tryFrom($name)?->label() ?? $name;
    }

    /**
     * Módulo del permiso: prefijo antes del punto.
     */
    public static function moduleOf(string $name): string
    {
        return Str::before($name, '.');
    }

    /**
     * Etiqueta del módulo para agrupar permisos.
     */
    public static function moduleLabel(string $module): string
    {
        return match ($module) {
            'organizational_units' => 'Unidades organizativas',
            'products' => 'Productos',
            'purchase_plans' => 'Planes de compra',
            'reports' => 'Reportes',
            'users' => 'Usuarios',
            'roles' => 'Roles',
            'permissions' => 'Permisos',
            'activity_log' => 'Auditoría',
            default => Str::headline($module),
        };
    }
}
