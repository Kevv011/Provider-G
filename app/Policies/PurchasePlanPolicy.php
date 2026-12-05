<?php

namespace App\Policies;

use App\Enums\PermissionName;
use App\Models\PurchasePlan;
use App\Models\User;

class PurchasePlanPolicy
{
    /**
     * Puede ver el listado de planes.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionName::ViewAllPurchasePlans)
            || $user->can(PermissionName::ManageOwnPurchasePlans);
    }

    /**
     * Puede ver el plan.
     */
    public function view(User $user, PurchasePlan $purchasePlan): bool
    {
        return $user->can(PermissionName::ViewAllPurchasePlans)
            || $this->ownsPlan($user, $purchasePlan);
    }

    /**
     * Puede crear planes de compra.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionName::ManageOwnPurchasePlans);
    }

    /**
     * Puede modificar el plan o sus líneas (solo en borrador).
     */
    public function update(User $user, PurchasePlan $purchasePlan): bool
    {
        return $this->ownsPlan($user, $purchasePlan) && $purchasePlan->isEditable();
    }

    /**
     * Puede eliminar el plan.
     */
    public function delete(User $user, PurchasePlan $purchasePlan): bool
    {
        return $this->update($user, $purchasePlan);
    }

    /**
     * Puede enviar el plan (solo en borrador).
     */
    public function submit(User $user, PurchasePlan $purchasePlan): bool
    {
        return $user->can(PermissionName::SubmitPurchasePlans) && $this->update($user, $purchasePlan);
    }

    /**
     * Puede marcar como entregado un plan enviado.
     */
    public function deliver(User $user, PurchasePlan $purchasePlan): bool
    {
        return $user->can(PermissionName::DeliverPurchasePlans) && $purchasePlan->isDeliverable();
    }

    /**
     * Gestiona planes de su unidad y el plan pertenece a ella.
     */
    private function ownsPlan(User $user, PurchasePlan $purchasePlan): bool
    {
        return $user->can(PermissionName::ManageOwnPurchasePlans)
            && $user->organizational_unit_id !== null
            && $user->organizational_unit_id === $purchasePlan->organizational_unit_id;
    }
}
