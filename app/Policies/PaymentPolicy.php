<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy extends BaseRolePolicy
{
    public function viewAny(User $user): bool { return $this->canManagePayments($user); }
    public function view(User $user, Payment $payment): bool { return $this->canManagePayments($user); }
    public function create(User $user): bool { return $this->canManagePayments($user); }
}
