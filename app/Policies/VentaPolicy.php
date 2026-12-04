<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Venta;

/**
 * Each user works only with the sales they captured. The inventory and the machotes stay shared.
 * An administrator who sees every sale would be added here later.
 */
class VentaPolicy
{
    /**
     * Whether the user can open the sale and its documents.
     */
    public function view(User $user, Venta $venta): bool
    {
        return (int) $venta->user_id === $user->id;
    }

    /**
     * Whether the user can edit, archive, restore the sale or change its status, notes and documents.
     */
    public function update(User $user, Venta $venta): bool
    {
        return (int) $venta->user_id === $user->id;
    }
}
