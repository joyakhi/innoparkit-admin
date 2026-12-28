<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\{ContactMessage, NewsletterSubscriber, PortfolioItem, Post, Testimonial};
use Illuminate\Http\Request;
class HomeController extends Controller {
 public static array $services = [
  ['Graphics Design','UI design, branding, logo, social media creatives and packaging that make your brand unforgettable.','M12 19l7-7 3 3-7 7-3-3zM18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z'],
  ['Video Editing','Professional video editing for YouTube, social media, ads and corporate films.','M23 7l-7 5 7 5V7zM14 5H3a2 2 0 00-2 2v10a2 2 0 002 2h11a2 2 0 002-2V7a2 2 0 00-2-2z'],
  ['Web Design & Development','Fast, modern, SEO-friendly websites and web applications built to convert visitors into customers.','M16 18l6-6-6-6M8 6l-6 6 6 6'],
  ['Mobile App Development','Android and cross-platform mobile apps with clean UX and reliable backends.','M5 2h14a2 2 0 012 2v16a2 2 0 01-2 2H5a2 2 0 01-2-2V4a2 2 0 012-2zM12 18h.01'],
  ['Custom Software Development','Tailor-made software, HR & education management systems and business automation.','M4 17l6-6-6-6M12 19h8'],
  ['E-Commerce Solutions','Online stores with secure payments, inventory and order management that sell while you sleep.','M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4zM3 6h18M16 10a4 4 0 01-8 0'],
  ['WordPress Development','Custom themes, plugins, WooCommerce and speed optimisation for WordPress sites.','M12 2a10 10 0 100 20 10 10 0 000-20zM2 12h20M12 2a15 15 0 010 20 15 15 0 010-20z'],
  ['AI Customization','AI chatbots, automation and custom AI features integrated into your product or workflow.','M12 2v4M12 18v4M4.9 4.9l2.8 2.8M16.3 16.3l2.8 2.8M2 12h4M18 12h4M4.9 19.1l2.8-2.8M16.3 7.7l2.8-2.8'],
  ['IT Consulting','Honest technology advice, architecture planning and digital transformation guidance.','M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z'],
 ];
 public function home() {
  $latest = Post::published()->with(['category','author'])->latest('published_at')->take(6)->get();
  $portfolio = PortfolioItem::orderBy('sort_order')->get();
  $testimonials = Testimonial::orderBy('sort_order')->get();
  return view('frontend.home',['services'=>self::$services,'latest'=>$latest,
   'portfolio'=>$portfolio,'testimonials'=>$testimonials]);
 }
 public function services() { return view('frontend.services',['services'=>self::$services]); }
 public function about() { return view('frontend.about'); }
 public function contact(Request $request) {
  return view('frontend.contact',['prefillSubject'=>$request->query('subject',''),
   'prefillMessage'=>$request->query('message','')]);
 }
 public function subscribe(Request $request) {
  $data = $request->validate(['email'=>'required|email|max:160']);
  NewsletterSubscriber::firstOrCreate(['email'=>strtolower($data['email'])]);
  return back()->with('success','Subscribed! Welcome to the InnoPark IT newsletter.');
 }
 public function sendMessage(Request $request) {
  $data = $request->validate(['name'=>'required|string|max:120','email'=>'required|email|max:160',
   'subject'=>'nullable|string|max:200','message'=>'required|string|max:5000']);
  ContactMessage::create($data);
  return back()->with('success','Thank you! Your message has been sent. We will reply soon.');
 }
}
