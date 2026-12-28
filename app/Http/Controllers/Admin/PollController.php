<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Poll;
use Illuminate\Http\Request;
class PollController extends Controller {
 public function index() {
  abort_unless(auth()->user()->can('homepage.view'),403);
  return view('admin.polls.index',['polls'=>Poll::with('options')->latest()->paginate(15)]);
 }
 public function create() {
  abort_unless(auth()->user()->can('homepage.create'),403);
  return view('admin.polls.form',['poll'=>new Poll(['is_active'=>true,'show_on'=>'both'])]);
 }
 public function store(Request $request) {
  abort_unless(auth()->user()->can('homepage.create'),403);
  $d=$request->validate(['question'=>'required|string|max:255',
   'show_on'=>'required|in:blog,homepage,both','options'=>'required|array|min:2',
   'options.*'=>'nullable|string|max:120']);
  $poll=Poll::create(['question'=>$d['question'],'show_on'=>$d['show_on'],
   'is_active'=>$request->boolean('is_active',true)]);
  foreach (array_filter(array_map('trim',$d['options'])) as $label)
   $poll->options()->create(['label'=>$label]);
  return redirect()->route('admin.polls.index')->with('success','Poll created.');
 }
 public function edit(Poll $poll) {
  abort_unless(auth()->user()->can('homepage.edit'),403);
  $poll->load('options');
  return view('admin.polls.form',compact('poll'));
 }
 public function update(Request $request, Poll $poll) {
  abort_unless(auth()->user()->can('homepage.edit'),403);
  $d=$request->validate(['question'=>'required|string|max:255',
   'show_on'=>'required|in:blog,homepage,both','options'=>'nullable|array',
   'options.*'=>'nullable|string|max:120']);
  $poll->update(['question'=>$d['question'],'show_on'=>$d['show_on'],
   'is_active'=>$request->boolean('is_active')]);
  foreach ((array)($d['options'] ?? []) as $id=>$label) {
   $label=trim((string)$label);
   if (is_numeric($id)) {
    $opt=$poll->options()->where('id',(int)$id)->first();
    if ($opt && $label!=='') $opt->update(['label'=>$label]);
    elseif ($opt && $label==='') $opt->delete();
   } elseif ($label!=='') $poll->options()->create(['label'=>$label]);
  }
  return redirect()->route('admin.polls.index')->with('success','Poll updated.');
 }
 public function destroy(Poll $poll) {
  abort_unless(auth()->user()->can('homepage.delete'),403);
  $poll->delete();
  return back()->with('success','Poll deleted.');
 }
}
