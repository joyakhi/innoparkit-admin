<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
class User extends Authenticatable {
 use HasFactory, Notifiable, HasRoles;
 protected $fillable = ['name','email','password','is_active','theme','bio','expertise','social_links'];
 protected $hidden = ['password','remember_token'];
 protected function casts(): array { return ['email_verified_at'=>'datetime','password'=>'hashed','is_active'=>'boolean','last_login_at'=>'datetime']; }
 public function isSuperAdmin(): bool { return $this->hasRole('Super Admin'); }
 public function activityLogs() { return $this->hasMany(ActivityLog::class); }
 protected static function booted(): void {
  static::deleting(function (User $user) {
   if ($user->isSuperAdmin() && User::role('Super Admin')->count() <= 1) {
    throw new \RuntimeException('The last Super Admin cannot be deleted.');
   }
  });
 }
 public function posts() { return $this->hasMany(Post::class,'author_id'); }
}