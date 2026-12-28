<?php
namespace App\Http\Middleware;
use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
class MaintenanceMode {
 public function handle(Request $request, Closure $next) {
  if (Setting::get('maintenance_mode','0') === '1'
   && !$request->is('admin*') && !$request->is('login*') && !$request->is('logout')
   && !$request->is('forgot-password*') && !$request->is('reset-password*')
   && !($request->user() && $request->user()->can('settings.view'))) {
   return response()->view('frontend.maintenance',[
    'title'=>Setting::get('maintenance_title','We will be back soon'),
    'description'=>Setting::get('maintenance_description','Our site is undergoing scheduled maintenance.'),
   ],503);
  }
  return $next($request);
 }
}
