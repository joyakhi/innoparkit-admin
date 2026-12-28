<?php
namespace App\Policies;
use App\Models\User;
class UserPolicy {
 public function viewAny(User $u): bool { return $u->can('users.view'); }
 public function view(User $u, User $t): bool { return $u->can('users.view') || $u->id===$t->id; }
 public function create(User $u): bool { return $u->can('users.create'); }
 public function update(User $u, User $t): bool {
  if ($t->isSuperAdmin() && !$u->isSuperAdmin()) return false;
  return $u->can('users.edit');
 }
 public function delete(User $u, User $t): bool {
  if ($u->id===$t->id || $t->isSuperAdmin()) return false;
  return $u->can('users.delete');
 }
}
