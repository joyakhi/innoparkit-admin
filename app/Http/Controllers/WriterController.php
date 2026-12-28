<?php
namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\User;
use App\Models\WriterApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
class WriterController extends Controller {
 public function apply() { return view('frontend.become-writer'); }
 public function storeApplication(Request $request) {
  if ($request->filled('website')) return back()->with('status','Application received. We will review it soon.');
  $data=$request->validate([
   'name'=>['required','string','max:120'],
   'email'=>['required','email','max:190'],
   'bio'=>['nullable','string','max:2000'],
   'expertise'=>['nullable','string','max:255'],
   'sample_link'=>['nullable','url','max:500'],
   'sample_text'=>['nullable','string','max:5000'],
   'social_links'=>['nullable','string','max:1000'],
  ]);
  if (empty($data['sample_link']) && empty($data['sample_text'])) {
   return back()->withInput()->withErrors(['sample_text'=>'Please add a sample writing link or paste a short sample.']);
  }
  WriterApplication::create($data+['status'=>'pending']);
  return back()->with('status','Application received! Our team will review it and email you if approved.');
 }
 public function author(User $user) {
  abort_unless($user->is_active,404);
  $posts=Post::published()->where('author_id',$user->id)
   ->with('category')->latest('published_at')->paginate(12);
  return view('frontend.author',compact('user','posts'));
 }
}
