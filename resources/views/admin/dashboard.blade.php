@extends('layouts.app')@section('title','Dashboard')@section('content')
<div class="mb-6"><h1 class="text-2xl font-bold">Welcome back, {{ auth()->user()->name }} 👋</h1>
<p class="text-slate-600 dark:text-slate-400 text-sm mt-1">Here is what is happening at {{ \App\Models\Setting::get('app_name','Innopark IT') }} today.</p></div>
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
 @foreach([['Total Users',$totalUsers,'bg-sky-600'],['Active Users',$activeUsers,'bg-emerald-600'],['Total Roles',$totalRoles,'bg-indigo-600'],['Total Permissions',$totalPermissions,'bg-amber-600']] as [$label,$value,$color])
 <div class="card p-5"><div class="flex items-center justify-between"><p class="text-sm text-slate-600 dark:text-slate-400">{{ $label }}</p><span class="w-2.5 h-2.5 rounded-full {{ $color }}"></span></div>
 <p class="text-3xl font-bold mt-2">{{ $value }}</p></div>@endforeach
</div>
<div class="grid lg:grid-cols-3 gap-4 mb-6">
 <div class="card p-5 lg:col-span-2"><h2 class="font-semibold mb-4">User registrations — last 14 days</h2>
  <div class="flex items-end gap-1.5 h-40">
   @foreach($chart as $point)<div class="flex-1 flex flex-col items-center gap-1 min-w-0">
    <span class="text-[10px] text-slate-600 dark:text-slate-400">{{ $point['total'] }}</span>
    <div class="w-full rounded-t-lg bg-gradient-to-t from-sky-600 to-indigo-500" style="height:{{ max(4, $point['total']/$maxChart*120) }}px"></div>
    <span class="text-[9px] text-slate-400 truncate w-full text-center">{{ $point['day'] }}</span></div>@endforeach
  </div></div>
 <div class="card p-5"><h2 class="font-semibold mb-4">Users by role</h2>
  @forelse($roleCounts as $role)<div class="flex justify-between py-2 border-b border-slate-100 dark:border-slate-800 text-sm">
   <span>{{ $role->name }}</span><span class="badge">{{ $role->users_count }}</span></div>
  @empty<p class="text-sm text-slate-600 dark:text-slate-400">No roles yet.</p>@endforelse
 </div>
</div>
<div class="grid lg:grid-cols-2 gap-4">
 <div class="card p-5"><h2 class="font-semibold mb-3">Recent registrations</h2>
  @forelse($recentUsers as $u)<div class="flex items-center gap-3 py-2 border-b border-slate-100 dark:border-slate-800">
   <span class="w-8 h-8 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center text-sm font-bold">{{ strtoupper(substr($u->name,0,1)) }}</span>
   <div class="min-w-0"><p class="text-sm font-medium truncate">{{ $u->name }}</p><p class="text-xs text-slate-600 dark:text-slate-400 truncate">{{ $u->email }}</p></div>
   <span class="ml-auto badge">{{ $u->getRoleNames()->first() ?? 'No role' }}</span></div>
  @empty<p class="text-sm text-slate-600 dark:text-slate-400">No users yet.</p>@endforelse</div>
 <div class="card p-5"><h2 class="font-semibold mb-3">Recent activity</h2>
  @forelse($activities as $a)<div class="py-2 border-b border-slate-100 dark:border-slate-800 text-sm">
   <p>{{ $a->description }}</p><p class="text-xs text-slate-600 dark:text-slate-400">{{ $a->user?->name ?? 'System' }} · {{ $a->created_at->diffForHumans() }}</p></div>
  @empty<p class="text-sm text-slate-600 dark:text-slate-400">No activity yet.</p>@endforelse</div>
</div>
@endsection
