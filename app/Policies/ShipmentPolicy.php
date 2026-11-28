<?php

namespace App\Policies;

use App\Models\Shipment;
use App\Models\User;

class ShipmentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model:
     * Customer can ONLY view their own shipments;
     * Operators and Admins can view all shipments.
     */
    public function view(User $user, Shipment $shipment): bool
    {
        if ($user->isAdmin() || $user->isOperator()) {
            return true;
        }

        return $user->id === $shipment->customer_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model:
     * Admin: full access
     * Operator: only if assigned as handler
     * Customer: cannot update
     */
    public function update(User $user, Shipment $shipment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isOperator() && $user->id === $shipment->handler_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model:
     * Admin: can delete if status is CREATED, BOOKED, or CANCELLED
     * Operator: can delete if assigned handler and status is CREATED, BOOKED, or CANCELLED
     * Customer: false
     */
    public function delete(User $user, Shipment $shipment): bool
    {
        if (!$shipment->canBeDeleted()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isOperator() && $user->id === $shipment->handler_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can generate or revoke public share tokens (staff only).
     */
    public function share(User $user, Shipment $shipment): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isOperator() && $user->id === $shipment->handler_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can record tracking events.
     */
    public function recordTracking(User $user, Shipment $shipment): bool
    {
        return $this->update($user, $shipment);
    }

    /**
     * Determine whether the user can raise or resolve exceptions.
     */
    public function manageExceptions(User $user, Shipment $shipment): bool
    {
        return $this->update($user, $shipment);
    }
}
