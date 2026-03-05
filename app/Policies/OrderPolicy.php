<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy extends BaseRolePolicy
{
    public function viewAny(User $user): bool { return $this->canOperateSales($user); }
    public function view(User $user, Order $order): bool { return $this->canOperateSales($user); }
    public function create(User $user): bool { return $this->canOperateSales($user); }
    public function update(User $user, Order $order): bool { return $this->canOperateSales($user); }
    public function delete(User $user, Order $order): bool { return $this->adminOrManager($user); }
}
