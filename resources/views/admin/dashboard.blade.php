@extends('layouts.app')@section('title','Dashboard')@section('content')
<div class="mb-6"><h1 class="text-2xl font-bold">Welcome back, {{ auth()->user()->name }} 👋</h1>
<p class="text-slate-600 dark:text-slate-400 text-sm mt-1">Here is what is happening at {{ \App\Models\Setting::get('app_name','Innopark IT') }} today.</p></div>
<div class="adm-grid adm-grid-4" style="margin-bottom:1rem">
 @foreach([['Blog Posts',$totalPosts,'admin.posts.index','posts.view'],['Pending Comments',$pendingComments,'admin.comments.index','comments.view'],['Contact Messages',$totalMessages,'admin.messages.index','messages.view'],['Active Slides',$activeSlides,'admin.sliders.index','homepage.view']] as [$label,$value,$route,$perm])
 @can($perm)<a href="{{ route($route) }}" class="card p-5" style="text-decoration:none;color:inherit;display:block">
  <p class="text-sm" style="color:var(--adm-mut);margin:0">{{ $label }}</p>
  <p style="font-size:1.9rem;font-weight:800;margin:.4rem 0 0">{{ $value }} @if($label==='Pending Comments' && $value>0)<span class="adm-badge-count">{{ $value }}</span>@endif</p>
  <p class="text-sm" style="color:#0369a1;font-weight:700;margin:.3rem 0 0">Open →</p></a>@endcan
 @endforeach
</div>
<div class="adm-grid adm-grid-4" style="margin-bottom:1rem">
 @foreach([['👁 Views Today',$viewsToday ?? 0],['Views This Week',$viewsWeek ?? 0],['Total Real Views',$viewsTotal ?? 0]] as [$label,$value])
 <div class="card p-5"><p class="text-sm" style="color:var(--adm-mut);margin:0">{{ $label }}</p>
 <p style="font-size:1.9rem;font-weight:800;margin:.4rem 0 0">{{ number_format($value) }}</p>
 <p class="text-sm" style="color:var(--adm-mut);margin:.3rem 0 0">Real visitors, unique per day</p></div>
 @endforeach
 <div class="card p-5"><p class="text-sm" style="color:var(--adm-mut);margin:0">Top Post</p>
 @if(!empty($topPosts) && $topPosts->isNotEmpty())
 <p style="font-weight:800;margin:.4rem 0 0"><a href="{{ route('admin.posts.show',$topPosts->first()) }}" style="color:inherit">{{ \Illuminate\Support\Str::limit($topPosts->first()->title,60) }}</a></p>
 <p class="text-sm" style="color:var(--adm-mut);margin:.3rem 0 0">{{ number_format($topPosts->first()->pageviews) }} views</p>
 @else<p style="margin:.4rem 0 0">No views yet</p>@endif</div>
</div>
@if(!empty($topPosts) && $topPosts->isNotEmpty())
<div class="card p-5" style="margin-bottom:1rem">
 <h2 class="adm-section-title" style="margin-bottom:.6rem">🔥 Top Posts (real views)</h2>
 @foreach($topPosts as $tp)
 <div style="display:flex;justify-content:space-between;gap:1rem;padding:.45rem 0;border-bottom:1px solid var(--adm-line)">
  <a href="{{ route('admin.posts.show',$tp) }}" style="color:inherit;font-weight:600">{{ $tp->title }}</a>
  <b>{{ number_format($tp->pageviews) }}</b></div>
 @endforeach
</div>
@endif
<div class="card p-5" style="margin-bottom:1rem">
 <h2 class="adm-section-title" style="margin-bottom:.8rem">Quick Actions</h2>
 <div style="display:flex;flex-wrap:wrap;gap:.6rem">
  @can('posts.create')<a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-sm">+ Add Post</a>@endcan
  @can('homepage.edit')<a href="{{ route('admin.homepage.index') }}" class="btn btn-ghost btn-sm">Homepage Sections</a>
  <a href="{{ route('admin.sliders.index') }}" class="btn btn-ghost btn-sm">Hero Slider</a>@endcan
  @can('ads.edit')<a href="{{ route('admin.ad-spaces.index') }}" class="btn btn-ghost btn-sm">Ad Spaces</a>@endcan
  @can('settings.view')<a href="{{ route('admin.settings.index') }}" class="btn btn-ghost btn-sm">Settings</a>@endcan
  <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm">View Website ↗</a>
 </div>
</div>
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
