<?php
namespace Tests\Feature;
use App\Models\{Faq, Service, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class RichEditorTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(); }
 public function test_rich_editor_on_all_full_description_fields(): void {
  $this->get('/'); // seed services/faqs/users
  $admin = User::where('email','admin@innoparkit.com')->firstOrFail();
  $svc = Service::firstOrFail(); $faq = Faq::firstOrFail();
  $pages = [
   '/admin/posts/create',
   '/admin/services/'.$svc->id.'/edit',
   '/admin/pages/create',
   '/admin/faqs/'.$faq->id.'/edit',
   '/admin/testimonials/create',
   '/admin/portfolio/create',
   '/admin/homepage',
  ];
  foreach ($pages as $url) {
   $this->actingAs($admin)->get($url)->assertOk()
    ->assertSee('data-rte', false)
    ->assertSee('rte-bar', false)
    ->assertSee('data-cmd="bold"', false)
    ->assertSee('data-cmd="insertUnorderedList"', false)
    ->assertSee('data-act="source"', false)
    ->assertSee('foreColor', false);
  }
 }
 public function test_rich_html_saves_and_renders_on_frontend(): void {
  $this->get('/');
  $admin = User::where('email','admin@innoparkit.com')->firstOrFail();
  $faq = Faq::firstOrFail();
  $this->actingAs($admin)->put('/admin/faqs/'.$faq->id, [
   'question'=>$faq->question,
   'answer'=>'<p><strong>Bold answer</strong> with <a href="/contact">link</a></p>',
   'sort_order'=>0,'is_active'=>1,
  ])->assertRedirect();
  $this->get('/')->assertOk()->assertSee('<strong>Bold answer</strong>', false);
 }
}
