<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy extends BaseRolePolicy
{
    public function viewAny(User $user): bool { return $this->canOperateSales($user); }
    public function view(User $user, Product $product): bool { return $this->canOperateSales($user); }
    public function create(User $user): bool { return $this->adminOrManager($user); }
    public function update(User $user, Product $product): bool { return $this->adminOrManager($user); }
    public function delete(User $user, Product $product): bool { return $user->hasRole('admin'); }
}
