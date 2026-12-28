<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, Comment, ContactMessage, Post, Slider, User};
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\{Permission, Role};
class DashboardController extends Controller {
 public function index() {
  abort_unless(auth()->user()->can('dashboard.view'),403);
  $registrations = User::selectRaw("DATE(created_at) as day, COUNT(*) as total")
   ->where('created_at','>=',now()->subDays(13)->startOfDay())->groupBy('day')->orderBy('day')->get();
  $days = collect(range(13,0))->map(fn($i)=>now()->subDays($i)->toDateString());
  $chart = $days->map(fn($d)=>['day'=>date('M j',strtotime($d)),'total'=>(int)($registrations->firstWhere('day',$d)->total ?? 0)]);
  return view('admin.dashboard', [
   'totalUsers'=>User::count(),'activeUsers'=>User::where('is_active',true)->count(),
   'totalRoles'=>Role::count(),'totalPermissions'=>Permission::count(),
   'recentUsers'=>User::with('roles')->latest()->take(6)->get(),
   'activities'=>ActivityLog::with('user')->latest()->take(8)->get(),
   'chart'=>$chart,'maxChart'=>max(1,$chart->max('total')),
   'roleCounts'=>Role::withCount('users')->get(),
   'totalPosts'=>Schema::hasTable('posts')?Post::count():0,
   'pendingComments'=>Schema::hasTable('comments')?Comment::where('status','pending')->count():0,
   'totalMessages'=>Schema::hasTable('contact_messages')?ContactMessage::count():0,
   'activeSlides'=>Schema::hasTable('sliders')?Slider::where('is_active',true)->count():0,
   'viewsToday'=>\App\Models\PageView::countSince(now()->toDateString()),
   'viewsWeek'=>\App\Models\PageView::countSince(now()->subDays(6)->toDateString()),
   'viewsTotal'=>Schema::hasTable('posts')?(int)Post::sum('pageviews'):0,
   'topPosts'=>Schema::hasTable('posts')
     ? Post::published()->orderByDesc('pageviews')->take(5)->get() : collect(),
  ]);
 }
}
