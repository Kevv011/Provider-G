<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\OrganizationalUnit;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Un usuario por rol y un solicitante por unidad organizativa.
     */
    public function run(): void
    {
        $this->createUser('Superadministrador', 'superadmin@provider.com', RoleName::Superadmin);
        $this->createUser('Administrador de Compras', 'compras@provider.com', RoleName::PurchasingAdmin);

        OrganizationalUnit::query()->orderBy('id')->each(function (OrganizationalUnit $unit): void {
            $this->createUser(
                "Solicitante {$unit->code}",
                'solicitante.'.strtolower((string) $unit->code).'@provider.com',
                RoleName::Requester,
                $unit,
            );
        });
    }

    private function createUser(string $name, string $email, RoleName $role, ?OrganizationalUnit $unit = null): void
    {
        $user = User::query()->updateOrCreate(['email' => $email], [
            'name' => $name,
            'password' => 'password',
        ]);

        // Campos fuera de $fillable: se asignan explícitamente.
        $user->forceFill([
            'email_verified_at' => $user->email_verified_at ?? now(),
            'organizational_unit_id' => $unit?->id,
        ])->save();

        $user->syncRoles($role);
    }
}
