<?php
namespace App\Support;
use App\Models\{Faq, Service, Setting, Slider};
use Illuminate\Support\Facades\Schema;
class HomepageDefaults {
 public static array $sections=[
  'services'=>['What We Do','Our Services','From a logo to a full software platform — everything your business needs online, under one roof.'],
  'about'=>['About Us','About InnoPark IT',''],
  'ai'=>['AI Services','AI Solutions for Your Business','Practical AI that saves time and wins customers — built and supported by our team.'],
  'quote'=>['Instant Quote','Instant Quote Calculator','Pick a service and options to see an estimated price range. Final quote depends on your exact requirements.'],
  'portfolio'=>['Portfolio','Our Portfolio','Recent work across graphics, video, web and apps.'],
  'blog'=>['Blog','Latest from the Blog','Tech news, reviews and guides from the InnoPark IT team.'],
  'testimonials'=>['Testimonials','What Clients Say',''],
  'faq'=>['FAQ','Frequently Asked Questions',''],
  'newsletter'=>['Newsletter','Join Our Newsletter','Tech tips, offers and new blog posts — once in a while, no spam.'],
  'cta'=>['','Have a project in mind?','Tell us about it — we usually reply within one business day.'],
 ];
 public static function slides(): array { return [
  ['badge'=>'Web & App Development','headline'=>'Transforming your {digital dreams} into reality','description'=>'Fast, modern websites and mobile apps built to win customers — designed, developed and supported by one team in Kishoreganj, Bangladesh.','theme'=>'navy'],
  ['badge'=>'Graphics & Video','headline'=>'Designs people {remember}, videos people watch','description'=>'Branding, logos, social media creatives and professional video editing that make your business look world-class.','theme'=>'purple'],
  ['badge'=>'AI Solutions','headline'=>'Practical {AI for your business}, built today','description'=>'AI chatbots, automation and custom AI features that save time, answer customers and grow sales — without the hype.','theme'=>'emerald'],
  ['badge'=>'E-Commerce & Software','headline'=>'Your store, {selling while you sleep}','description'=>'E-commerce platforms and custom software — HR, education and business systems tailored exactly to how you work.','theme'=>'sunset'],
 ]; }
 public static function services(): array { return [
  ['pen','Graphics Design','UI design, branding, logo, social media creatives and packaging that make your brand unforgettable.'],
  ['video','Video Editing','Professional video editing for YouTube, social media, ads and corporate films.'],
  ['code','Web Design & Development','Fast, modern, SEO-friendly websites and web applications built to convert visitors into customers.'],
  ['mobile','Mobile App Development','Android and cross-platform mobile apps with clean UX and reliable backends.'],
  ['software','Custom Software Development','Tailor-made software, HR & education management systems and business automation.'],
  ['cart','E-Commerce Solutions','Online stores with secure payments, inventory and order management that sell while you sleep.'],
  ['globe','WordPress Development','Custom themes, plugins, WooCommerce and speed optimisation for WordPress sites.'],
  ['ai','AI Customization','AI chatbots, automation and custom AI features integrated into your product or workflow.'],
  ['chat','IT Consulting','Honest technology advice, architecture planning and digital transformation guidance.'],
 ]; }
 public static function faqs(): array { return [
  ['How much does a website cost?','It depends on pages and features. Use the Instant Quote calculator above for a range, then contact us for an exact quote — no hidden costs.'],
  ['How long does a project take?','A logo or social media pack takes days, a business website 1–3 weeks, and custom software or apps are planned in milestones with you.'],
  ['Do you work with clients outside Bangladesh?','Yes — we work remotely with clients in the US, UK, Australia, Canada and beyond, with clear English communication.'],
  ['Can you add AI features to my existing site?','Yes. We build AI chatbots, automation and custom AI features that integrate with your current website or workflow.'],
  ['What support do you offer after launch?','Updates, fixes and growth support packages are available for every project we deliver.'],
 ]; }
 public static function settings(): array {
  $s=[];
  foreach (self::$sections as $k=>[$eye,$head,$sub]) {
   $s["home_{$k}_enabled"]='1'; $s["home_{$k}_eyebrow"]=$eye;
   $s["home_{$k}_heading"]=$head; $s["home_{$k}_subheading"]=$sub;
  }
  $s+=[
   'home_about_text'=>'Founded in 2023 in Kishoreganj, Dhaka, Bangladesh, InnoPark IT is a small, focused team of designers, developers and editors helping businesses go digital — with honest advice, modern technology and designs people remember.',
   'home_stat1_value'=>'2023','home_stat1_label'=>'Founded',
   'home_stat2_value'=>'2–10','home_stat2_label'=>'Team members',
   'home_stat3_value'=>'9+','home_stat3_label'=>'Service areas',
   'home_counter1_value'=>'3','home_counter1_label'=>'Years since 2023',
   'home_counter2_value'=>'50','home_counter2_label'=>'Projects delivered',
   'home_counter3_value'=>'9','home_counter3_label'=>'Service areas',
   'comments_enabled'=>'1','comments_auto_approve'=>'0','reactions_enabled'=>'1',
  ];
  foreach ([['Creative first','Design-led thinking in every project, from branding to software UI.'],
   ['End-to-end','Design, development, content and support under one roof.'],
   ['Honest pricing','Clear quotes, no hidden costs, made for growing businesses.'],
   ['Ongoing support','We stay with you after launch — updates, fixes and growth.']] as $i=>[$t,$d]) {
   $s['home_about_card'.($i+1).'_title']=$t; $s['home_about_card'.($i+1).'_text']=$d;
  }
  foreach ([['AI Chatbot Development','Customer-support and sales chatbots for your website, Facebook page and WhatsApp.'],
   ['AI Automation','Automate replies, reports, data entry and repetitive workflows.'],
   ['AI Customization','Custom AI features trained around your products, documents and processes.'],
   ['AI Video & Graphics','AI-assisted video editing, product photos and ad creatives at speed.']] as $i=>[$t,$d]) {
   $s['home_ai_card'.($i+1).'_title']=$t; $s['home_ai_card'.($i+1).'_text']=$d;
  }
  return $s;
 }
 /** Insert defaults only when empty/missing — safe on live DB. */
 public static function ensureSeeded(): void {
  try {
   if (Schema::hasTable('settings'))
    foreach (self::settings() as $k=>$v) if (Setting::get($k)===null) Setting::set($k,$v);
   if (Schema::hasTable('sliders') && Slider::count()===0)
    foreach (self::slides() as $i=>$s) Slider::create($s+[
     'cta1_text'=>'Start Your Project →','cta1_link'=>'/contact',
     'cta2_text'=>'Explore Services','cta2_link'=>'/services','sort_order'=>$i,'is_active'=>true]);
   if (Schema::hasTable('services') && Service::count()===0)
    foreach (self::services() as $i=>[$icon,$title,$desc])
     Service::create(['icon'=>$icon,'title'=>$title,'description'=>$desc,'sort_order'=>$i,'is_active'=>true]);
   if (Schema::hasTable('faqs') && Faq::count()===0)
    foreach (self::faqs() as $i=>[$q,$a])
     Faq::create(['question'=>$q,'answer'=>$a,'sort_order'=>$i,'is_active'=>true]);
  } catch (\Throwable) {}
 }
 public static function section(string $key): array {
  [$eye,$head,$sub]=self::$sections[$key] ?? ['','',''];
  return [
   'enabled'=>Setting::get("home_{$key}_enabled",'1')==='1',
   'eyebrow'=>Setting::get("home_{$key}_eyebrow",$eye),
   'heading'=>Setting::get("home_{$key}_heading",$head),
   'subheading'=>Setting::get("home_{$key}_subheading",$sub),
  ];
 }
}
