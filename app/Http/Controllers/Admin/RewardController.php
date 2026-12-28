<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use App\Models\WriterPayout;
use Illuminate\Http\Request;
class RewardController extends Controller {
 public static function rate(): float {
  return (float)(Setting::get('reward_rate_per_1000','1') ?: 0);
 }
 public static function earningsFor(User $user): array {
  $views=(int)Post::where('author_id',$user->id)->where('status','published')->sum('pageviews');
  $posts=Post::where('author_id',$user->id)->where('status','published')->count();
  $earned=round($views/1000*self::rate(),2);
  $paid=0;
  try { $paid=(float)WriterPayout::where('user_id',$user->id)
   ->where('status','paid')->sum('amount'); } catch (\Throwable) {}
  return ['views'=>$views,'posts'=>$posts,'earned'=>$earned,'paid'=>round($paid,2),
   'balance'=>round($earned-$paid,2)];
 }
 public function index() {
  $me=auth()->user();
  $isWriter=$me->hasRole('Writer') && !$me->hasAnyRole(['Super Admin','Admin','Editor']);
  abort_unless($me->can('rewards.view') || $me->can('writers.view') || $me->can('writer.view'),403);
  $writers=collect();
  if (!$isWriter) {
   $writers=User::role('Writer')->orderBy('name')->get()
    ->map(fn($u)=>['user'=>$u]+self::earningsFor($u));
  }
  return view('admin.rewards.index',[
   'isWriter'=>$isWriter,'mine'=>self::earningsFor($me),'writers'=>$writers,
   'rate'=>self::rate(),'minPayout'=>(float)(Setting::get('reward_min_payout','10') ?: 0),
   'payouts'=>WriterPayout::with('user')
     ->when($isWriter,fn($q)=>$q->where('user_id',$me->id))
     ->latest()->take(30)->get(),
  ]);
 }
 public function updateSettings(Request $request) {
  abort_unless(auth()->user()->can('rewards.edit'),403);
  $d=$request->validate(['reward_rate_per_1000'=>'required|numeric|min:0',
   'reward_min_payout'=>'nullable|numeric|min:0']);
  Setting::set('reward_rate_per_1000',(string)$d['reward_rate_per_1000']);
  Setting::set('reward_min_payout',(string)($d['reward_min_payout'] ?? 10));
  return back()->with('success','Reward settings saved.');
 }
 public function payout(Request $request) {
  abort_unless(auth()->user()->can('rewards.edit'),403);
  $d=$request->validate(['user_id'=>'required|exists:users,id',
   'amount'=>'required|numeric|min:0.01','note'=>'nullable|string|max:500']);
  WriterPayout::create($d+['status'=>'paid','paid_at'=>now()]);
  return back()->with('success','Payout recorded.');
 }
}
