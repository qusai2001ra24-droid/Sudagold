<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;

class CustomerPolicy extends BaseRolePolicy
{
    public function viewAny(User $user): bool { return $this->canOperateSales($user); }
    public function view(User $user, Customer $customer): bool { return $this->canOperateSales($user); }
    public function create(User $user): bool { return $this->canOperateSales($user); }
    public function update(User $user, Customer $customer): bool { return $this->canOperateSales($user); }
}
