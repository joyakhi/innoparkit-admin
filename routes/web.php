<?php
use App\Http\Controllers\Admin\{ActivityLogController, DashboardController, PermissionController, ProfileController, RoleController, SettingsController, UserController};
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;
Route::get('/', fn () => redirect()->route(auth()->check() ? 'admin.dashboard' : 'login'));
Route::middleware('guest')->group(function () {
 Route::get('/login',[AuthController::class,'showLogin'])->name('login');
 Route::post('/login',[AuthController::class,'login']);
 Route::get('/forgot-password',[AuthController::class,'showForgot'])->name('password.request');
 Route::post('/forgot-password',[AuthController::class,'forgot'])->name('password.email');
 Route::get('/reset-password/{token}',[AuthController::class,'showReset'])->name('password.reset');
 Route::post('/reset-password',[AuthController::class,'reset'])->name('password.update');
});
Route::middleware('auth')->group(function () {
 Route::post('/logout',[AuthController::class,'logout'])->name('logout');
 Route::prefix('admin')->name('admin.')->group(function () {
  Route::get('/',[DashboardController::class,'index'])->name('dashboard');
  Route::resource('users',UserController::class);
  Route::post('users/{user}/toggle',[UserController::class,'toggle'])->name('users.toggle');
  Route::post('users-bulk',[UserController::class,'bulk'])->name('users.bulk');
  Route::resource('roles',RoleController::class);
  Route::resource('permissions',PermissionController::class)->except('show');
  Route::get('settings',[SettingsController::class,'index'])->name('settings.index');
  Route::put('settings',[SettingsController::class,'update'])->name('settings.update');
  Route::get('activity-logs',[ActivityLogController::class,'index'])->name('activity.index');
  Route::get('profile',[ProfileController::class,'show'])->name('profile');
  Route::put('profile',[ProfileController::class,'update'])->name('profile.update');
  Route::put('profile/password',[ProfileController::class,'password'])->name('profile.password');
  Route::post('theme',[ProfileController::class,'theme'])->name('theme');
 });
});
