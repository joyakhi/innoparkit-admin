<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Comment, Setting};
use Illuminate\Http\Request;
class CommentController extends Controller {
 public function index(Request $request) {
  abort_unless(auth()->user()->can('comments.view'),403);
  $status=$request->query('status');
  $comments=Comment::with(['post','parent'])
   ->when(in_array($status,['pending','approved']),fn($q)=>$q->where('status',$status))
   ->latest()->paginate(20)->withQueryString();
  $pendingCount=Comment::where('status','pending')->count();
  $approvedCount=Comment::where('status','approved')->count();
  return view('admin.comments.index',compact('comments','pendingCount','approvedCount','status'));
 }
 public function approve(Comment $comment) {
  abort_unless(auth()->user()->can('comments.edit'),403);
  $comment->update(['status'=>'approved']);
  return back()->with('success','Comment approved — now visible on the article.');
 }
 public function unapprove(Comment $comment) {
  abort_unless(auth()->user()->can('comments.edit'),403);
  $comment->update(['status'=>'pending']);
  return back()->with('success','Comment moved back to pending.');
 }
 public function destroy(Comment $comment) {
  abort_unless(auth()->user()->can('comments.delete'),403);
  $comment->delete();
  return back()->with('success','Comment deleted.');
 }
 public function settings(Request $request) {
  abort_unless(auth()->user()->can('comments.edit'),403);
  Setting::set('comments_enabled',$request->boolean('comments_enabled')?'1':'0');
  Setting::set('comments_auto_approve',$request->boolean('comments_auto_approve')?'1':'0');
  Setting::set('reactions_enabled',$request->boolean('reactions_enabled')?'1':'0');
  return back()->with('success','Comment & reaction settings saved.');
 }
}
