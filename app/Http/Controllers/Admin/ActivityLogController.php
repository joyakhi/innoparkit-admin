<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
class ActivityLogController extends Controller {
 public function index(Request $request) {
  abort_unless(auth()->user()->can('activity-logs.view'),403);
  $logs = ActivityLog::with('user')
   ->when($request->search, fn($q,$s)=>$q->where('action','like',"%$s%")->orWhere('description','like',"%$s%"))
   ->latest()->paginate(15)->withQueryString();
  return view('admin.activity.index', compact('logs'));
 }
}
