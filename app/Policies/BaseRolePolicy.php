<?php

namespace App\Policies;

use App\Models\User;

abstract class BaseRolePolicy
{
    protected function adminOrManager(User $user): bool
    {
        return $user->hasRole('admin', 'manager');
    }

    protected function canOperateSales(User $user): bool
    {
        return $user->hasRole('admin', 'manager', 'sales_employee');
    }

    protected function canManagePayments(User $user): bool
    {
        return $user->hasRole('admin', 'manager', 'accountant');
    }
}
