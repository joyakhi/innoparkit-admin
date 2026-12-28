<?php
namespace App\Policies;
use App\Models\User;
use Spatie\Permission\Models\Role;
class RolePolicy {
 public function viewAny(User $u): bool { return $u->can('roles.view'); }
 public function view(User $u, Role $r): bool { return $u->can('roles.view'); }
 public function create(User $u): bool { return $u->can('roles.create'); }
 public function update(User $u, Role $r): bool {
  if ($r->name==='Super Admin' && !$u->isSuperAdmin()) return false;
  return $u->can('roles.edit');
 }
 public function delete(User $u, Role $r): bool {
  if ($r->name==='Super Admin') return false;
  return $u->can('roles.delete');
 }
}
