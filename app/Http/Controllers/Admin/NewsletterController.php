<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
class NewsletterController extends Controller {
 public function index() {
  abort_unless(auth()->user()->can('newsletter.view'),403);
  return view('admin.newsletter.index',['subscribers'=>NewsletterSubscriber::latest()->paginate(30)]);
 }
 public function destroy(NewsletterSubscriber $newsletter) {
  abort_unless(auth()->user()->can('newsletter.delete'),403);
  $newsletter->delete();
  return back()->with('success','Subscriber removed.');
 }
}
