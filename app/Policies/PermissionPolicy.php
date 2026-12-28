<?php
namespace App\Policies;
use App\Models\User;
use Spatie\Permission\Models\Permission;
class PermissionPolicy {
 public function viewAny(User $u): bool { return $u->can('permissions.view'); }
 public function create(User $u): bool { return $u->can('permissions.create'); }
 public function update(User $u, Permission $p): bool { return $u->can('permissions.edit'); }
 public function delete(User $u, Permission $p): bool { return $u->can('permissions.delete'); }
}
