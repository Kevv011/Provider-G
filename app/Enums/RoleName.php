<?php

namespace App\Enums;

use Illuminate\Support\Str;

enum RoleName: string
{
    case Superadmin = 'superadmin';
    case PurchasingAdmin = 'purchasing_admin';
    case Requester = 'requester';

    /**
     * Etiqueta para la interfaz.
     */
    public function label(): string
    {
        return match ($this) {
            self::Superadmin => 'Superadministrador',
            self::PurchasingAdmin => 'Administrador de compras',
            self::Requester => 'Solicitante',
        };
    }

    /**
     * Etiqueta de cualquier rol; los creados desde la interfaz usan su nombre.
     */
    public static function labelFor(string $name): string
    {
        return self::tryFrom($name)?->label() ?? Str::headline($name);
    }

    /**
     * Permisos del rol. Superadmin no los necesita: tiene acceso total vía Gate::before.
     *
     * @return list<PermissionName>
     */
    public function permissions(): array
    {
        return match ($this) {
            self::Superadmin => [],
            self::PurchasingAdmin => [
                PermissionName::ViewOrganizationalUnits,
                PermissionName::ManageOrganizationalUnits,
                PermissionName::ViewProducts,
                PermissionName::ManageProducts,
                PermissionName::ViewAllPurchasePlans,
                PermissionName::DeliverPurchasePlans,
                PermissionName::ViewReports,
                PermissionName::ViewActivityLog,
            ],
            self::Requester => [
                PermissionName::ManageOwnPurchasePlans,
                PermissionName::SubmitPurchasePlans,
                PermissionName::ViewReports,
            ],
        };
    }
}
