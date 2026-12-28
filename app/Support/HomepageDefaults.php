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

 /** Detail-page content per seeded service (editable in Admin → Services). */
 public static function serviceDetails(): array { return [
  'Graphics Design'=>['slug'=>'graphics-design','price_from'=>'From $50',
   'features'=>['Logo & brand identity','Social media creatives','Packaging design','UI design for web & apps','Print-ready files (AI, EPS, PDF, PNG)'],
   'content'=>'<h2>Designs people remember</h2><p>Your brand is judged in seconds. We create logos, social media creatives, packaging and UI designs that look premium on every screen and in print — consistent colours, clean typography and files ready for any use.</p><h3>How we work</h3><p>We start with your goals and audience, share concepts, refine with your feedback, and deliver final files in every format you need.</p>'],
  'Video Editing'=>['slug'=>'video-editing','price_from'=>'From $80',
   'features'=>['YouTube & social media videos','Ads & promo films','Corporate videos','Subtitles & captions','Motion graphics & colour grading'],
   'content'=>'<h2>Videos people watch to the end</h2><p>Professional editing for YouTube, Facebook, TikTok, ads and corporate films — tight cuts, captions, motion graphics and colour that keeps viewers watching.</p><h3>How we work</h3><p>Send your raw footage, we edit a first cut fast, then polish with your feedback until it is ready to publish.</p>'],
  'Web Design & Development'=>['slug'=>'web-design-development','price_from'=>'From $600',
   'features'=>['Custom responsive design','Fast, SEO-friendly build','CMS you can edit yourself','Contact & quote forms','Analytics setup'],
   'content'=>'<h2>Websites built to win customers</h2><p>Fast, modern, SEO-friendly websites and web applications designed around your customers — clear pages, strong calls to action and performance that Google rewards.</p><h3>How we work</h3><p>Discovery, design, development, testing and launch — with training so you can update content yourself.</p>'],
  'Mobile App Development'=>['slug'=>'mobile-app-development','price_from'=>'From $1,500',
   'features'=>['Android & cross-platform apps','Clean, friendly UX','Secure backend & API','Push notifications','Play Store publishing help'],
   'content'=>'<h2>Apps your customers love to open</h2><p>Android and cross-platform mobile apps with clean UX and reliable backends — from MVP to full product, planned in milestones with you.</p><h3>How we work</h3><p>We prototype the key screens first, then build, test on real devices and help you publish.</p>'],
  'Custom Software Development'=>['slug'=>'custom-software-development','price_from'=>'From $1,200',
   'features'=>['HR & education management systems','Business automation','Dashboards & reports','Role-based access','Ongoing support'],
   'content'=>'<h2>Software tailored to how you work</h2><p>Off-the-shelf tools rarely fit. We build tailor-made software — HR, education management and business automation — around your exact workflow.</p><h3>How we work</h3><p>We map your process, build in milestones you can test, and support you after launch.</p>'],
  'E-Commerce Solutions'=>['slug'=>'e-commerce-solutions','price_from'=>'From $900',
   'features'=>['Online store setup','Secure payments','Inventory & order management','Product pages that sell','Delivery & discount rules'],
   'content'=>'<h2>Your store, selling while you sleep</h2><p>Complete e-commerce platforms with secure payments, inventory and order management — designed so visitors become buyers.</p><h3>How we work</h3><p>Store design, product setup, payment integration and launch, plus training for your team.</p>'],
  'WordPress Development'=>['slug'=>'wordpress-development','price_from'=>'From $400',
   'features'=>['Custom themes','Plugin development','WooCommerce stores','Speed optimisation','Security & updates'],
   'content'=>'<h2>WordPress, done properly</h2><p>Custom themes, plugins, WooCommerce and speed optimisation for WordPress sites that stay fast, secure and easy to manage.</p><h3>How we work</h3><p>We audit your current site, fix what slows it down, and build what you need next.</p>'],
  'AI Customization'=>['slug'=>'ai-customization','price_from'=>'From $700',
   'features'=>['AI chatbots for web & WhatsApp','Workflow automation','Custom AI features','AI video & graphics','Integration with your tools'],
   'content'=>'<h2>Practical AI for your business</h2><p>AI chatbots, automation and custom AI features integrated into your product or workflow — saving time and answering customers around the clock.</p><h3>How we work</h3><p>We find the highest-value use case first, build it, and measure the result with you.</p>'],
  'IT Consulting'=>['slug'=>'it-consulting','price_from'=>'From $100',
   'features'=>['Technology advice','Architecture planning','Digital transformation roadmap','Vendor & tool selection','Team training'],
   'content'=>'<h2>Honest technology advice</h2><p>Not sure what to build or buy? We give clear, vendor-neutral advice, architecture planning and a digital transformation roadmap you can act on.</p><h3>How we work</h3><p>A focused session on your goals, then a written plan with costs and priorities.</p>'],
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
   'page_services_heading'=>'Our Services','page_services_sub'=>'Everything your business needs online, under one roof.',
   'page_about_heading'=>'About InnoPark IT','page_about_sub'=>'',
   'page_contact_heading'=>'Contact Us','page_contact_sub'=>'Get in touch — we usually reply within one business day.',
   'page_blog_heading'=>'Blog','page_blog_sub'=>'Tech news, reviews and guides.',
   'page_writer_heading'=>'Become a Writer','page_writer_sub'=>'Write for InnoPark IT and reach our readers.',
   'header_cta_text'=>'Get a Quote','header_cta_link'=>'/contact',
   'footer_stay_heading'=>'Stay Updated','footer_stay_text'=>'Read our blog or write for us.',
   'footer_cta_text'=>'Get a Free Quote','footer_cta_link'=>'/contact',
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
   if (Schema::hasTable('services')) {
    $details=self::serviceDetails();
    if (Service::count()===0)
     foreach (self::services() as $i=>[$icon,$title,$desc]) {
      $d=$details[$title] ?? [];
      Service::create(['icon'=>$icon,'title'=>$title,'description'=>$desc,'sort_order'=>$i,'is_active'=>true,
       'slug'=>$d['slug'] ?? null,'content'=>$d['content'] ?? null,'features'=>$d['features'] ?? null,
       'price_from'=>$d['price_from'] ?? null,'cta_text'=>'Get a Free Quote',
       'cta_link'=>'/contact?subject='.urlencode($title),
       'seo_title'=>$title,'seo_description'=>$desc]);
     }
    // Backfill detail fields on existing seeded rows — only where still empty,
    // so anything edited in admin is never overwritten.
    if (Schema::hasColumn('services','slug'))
     foreach (Service::all() as $svc) {
      $d=$details[$svc->title] ?? null; $dirty=false;
      if (empty($svc->slug)) { $base=$d['slug'] ?? \Illuminate\Support\Str::slug($svc->title);
       $slug=$base; $n=2;
       while (Service::where('slug',$slug)->where('id','!=',$svc->id)->exists()) $slug=$base.'-'.$n++;
       $svc->slug=$slug; $dirty=true; }
      if ($d) foreach (['content','features','price_from'] as $f)
       if (empty($svc->$f)) { $svc->$f=$d[$f]; $dirty=true; }
      if (empty($svc->cta_text)) { $svc->cta_text='Get a Free Quote'; $dirty=true; }
      if (empty($svc->cta_link)) { $svc->cta_link='/contact?subject='.urlencode($svc->title); $dirty=true; }
      if (empty($svc->seo_title)) { $svc->seo_title=$svc->title; $dirty=true; }
      if (empty($svc->seo_description)) { $svc->seo_description=$svc->description; $dirty=true; }
      if ($dirty) $svc->saveQuietly();
     }
   }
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
