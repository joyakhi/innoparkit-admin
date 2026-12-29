<?php
namespace Tests\Feature;
use App\Models\{Media, Post, Setting, User};
use App\Services\GeminiImage;
use App\Support\Theme;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{Http, Storage};
use Tests\TestCase;
class AiImageTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(DatabaseSeeder::class); }
 private function user(string $email): User { return User::where('email',$email)->first(); }
 private function fakeGemini(): void {
  // 1x1 transparent PNG
  $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAwMCAO+ip1sAAAAASUVORK5CYII=');
  Http::fake(['generativelanguage.googleapis.com/*' => Http::response([
   'candidates' => [['content' => ['parts' => [
    ['inlineData' => ['mimeType' => 'image/png', 'data' => base64_encode($png)]],
   ]]]],
  ], 200)]);
 }

 public function test_no_key_graceful_and_no_api_call(): void {
  Setting::set('ai_image_provider','gemini'); // default provider is free Pollinations
  Http::fake();
  $super = $this->user('admin@innoparkit.com');
  $this->actingAs($super)->get('/admin/ai-image')->assertOk()
   ->assertSee('No Gemini API key saved yet')->assertSee('Pollinations');
  $this->actingAs($super)->post('/admin/ai-image/generate', ['prompt' => 'a cat'])
   ->assertRedirect()->assertSessionHas('error');
  Http::assertNothingSent();
  $this->assertSame(0, Media::where('path','like','ai-images/%')->count());
 }

 public function test_settings_ai_tab_saves_key_encrypted_never_exposed(): void {
  $super = $this->user('admin@innoparkit.com');
  $this->actingAs($super)->get('/admin/settings?tab=ai')->assertOk()
   ->assertSee('AI Image Generator')->assertSee('Pollinations — FREE, no key')->assertSee('Daily Limit per User')
   ->assertSee('Allow guests')->assertSee('Homepage Section');
  $this->actingAs($super)->put('/admin/settings', [
   '_tab' => 'ai', 'gemini_api_key' => 'test-secret-key-123',
   'gemini_image_model' => 'gemini-2.5-flash-image',
   'ai_image_enabled' => '1', 'show_ai_image_home' => '1',
   'ai_image_daily_limit' => '5',
   'ai_image_home_heading' => 'Make Images with AI',
   'ai_image_home_button' => 'Create Now',
  ])->assertRedirect();
  $stored = Setting::get('gemini_api_key');
  $this->assertNotSame('test-secret-key-123', $stored);
  $this->assertStringNotContainsString('test-secret-key-123', $stored);
  $this->assertSame('test-secret-key-123', GeminiImage::apiKey());
  $this->assertArrayNotHasKey('gemini_api_key', Setting::allKeyed());
  $this->actingAs($super)->get('/admin/settings?tab=ai')->assertOk()
   ->assertSee('API key saved (encrypted)')->assertDontSee('test-secret-key-123');
  $this->get('/')->assertOk()->assertDontSee('test-secret-key-123');
  // blank keeps key; clear removes it
  $this->actingAs($super)->put('/admin/settings', ['_tab'=>'ai','gemini_api_key'=>'',
   'ai_image_enabled'=>'1','show_ai_image_home'=>'1'])->assertRedirect();
  $this->assertSame('test-secret-key-123', GeminiImage::apiKey());
  $this->actingAs($super)->put('/admin/settings', ['_tab'=>'ai','clear_gemini_api_key'=>'1',
   'ai_image_enabled'=>'1','show_ai_image_home'=>'1'])->assertRedirect();
  $this->assertFalse(GeminiImage::hasKey());
 }

 public function test_generate_saves_gallery_preview_download_featured(): void {
  Storage::fake('public');
  Setting::set('ai_image_provider','gemini'); GeminiImage::saveKey('test-secret-key-123');
  $this->fakeGemini();
  $super = $this->user('admin@innoparkit.com');
  $this->actingAs($super)->post('/admin/ai-image/generate', [
   'prompt' => 'A smartphone on a desk, realistic photo', 'aspect' => '16:9', 'size' => '2K',
  ])->assertRedirect()->assertSessionHas('success');
  Http::assertSent(function ($request) {
   return $request->hasHeader('x-goog-api-key', 'test-secret-key-123')
    && str_contains($request->url(), 'gemini-2.5-flash-image:generateContent')
    && $request['generationConfig']['imageConfig']['aspectRatio'] === '16:9'
    && $request['generationConfig']['imageConfig']['imageSize'] === '2K';
  });
  $media = Media::where('path','like','ai-images/%')->first();
  $this->assertNotNull($media);
  Storage::disk('public')->assertExists($media->path);
  $this->actingAs($super)->get('/admin/ai-image?generated='.$media->id)->assertOk()
   ->assertSee('Your generated image')->assertSee('Download');
  $this->actingAs($super)->get('/admin/ai-image/'.$media->id.'/download')->assertOk();
  $post = Post::first();
  $this->actingAs($super)->post('/admin/ai-image/'.$media->id.'/featured', ['post_id' => $post->id])
   ->assertRedirect()->assertSessionHas('success');
  $this->assertSame($media->path, $post->fresh()->featured_image);
 }

 public function test_permissions_and_daily_limit_and_disable(): void {
  Storage::fake('public');
  Setting::set('ai_image_provider','gemini'); GeminiImage::saveKey('test-secret-key-123');
  $this->fakeGemini();
  $viewer = $this->user('neo@innoparkit.com');
  $this->actingAs($viewer)->get('/admin/ai-image')->assertForbidden();
  $this->actingAs($viewer)->get('/admin')->assertOk()->assertDontSee('AI Image Generator');
  $writer = User::create(['name'=>'W','email'=>'w2@test.com','password'=>bcrypt('password'),'is_active'=>true]);
  $writer->assignRole('Writer');
  $this->actingAs($writer)->get('/admin/ai-image')->assertOk();
  Setting::set('ai_image_daily_limit', '1');
  $this->actingAs($writer)->post('/admin/ai-image/generate', ['prompt' => 'first image'])
   ->assertSessionHas('success');
  $this->actingAs($writer)->post('/admin/ai-image/generate', ['prompt' => 'second image'])
   ->assertSessionHas('error');
  $this->assertSame(1, Media::where('path','like','ai-images/%')->count());
  Setting::set('ai_image_daily_limit', '20');
  Setting::set('ai_image_enabled', '0');
  $this->actingAs($writer)->post('/admin/ai-image/generate', ['prompt' => 'third image'])
   ->assertSessionHas('error');
  $this->get('/')->assertOk()->assertDontSee('ai-image-generator', false);
 }

 public function test_homepage_section_toggle_and_guest_flow(): void {
  Storage::fake('public');
  $this->get('/')->assertOk()->assertSee('ai-image-generator', false)
   ->assertSee('Create Stunning Images with AI')->assertSee('Log in to generate')
   ->assertSee('ip-ai-cta',false)->assertSee('.ip-ai-cta .ip-h2{color:#ffffff!important}',false);
  Setting::set('show_ai_image_home', '0');
  $this->get('/')->assertOk()->assertDontSee('ai-image-generator', false);
  Setting::set('show_ai_image_home', '1');
  Setting::set('ai_image_home_heading', 'Make Images with AI');
  Setting::set('ai_image_home_button', 'Create Now');
  // guest not allowed yet
  $this->post('/ai-image/generate', ['prompt' => 'a cat'])->assertForbidden();
  Setting::set('ai_image_guest_allowed', '1');
  Setting::set('ai_image_provider','gemini'); GeminiImage::saveKey('test-secret-key-123');
  $this->fakeGemini();
  $this->get('/')->assertOk()->assertSee('Make Images with AI')->assertSee('Create Now')
   ->assertDontSee('Log in to generate');
  $this->post('/ai-image/generate', ['prompt' => 'A cat astronaut', 'aspect' => '1:1'])
   ->assertRedirect()->assertSessionHas('ai_generated_id');
  $media = Media::where('path','like','ai-images/%')->first();
  $this->assertNotNull($media);
  $this->get('/ai-image/'.$media->id.'/download')->assertOk();
 }

 public function test_default_pollinations_free_no_key_generates(): void {
  Storage::fake('public');
  $jpg = "\xFF\xD8\xFF\xE0".str_repeat('x',2000);
  Http::fake(['image.pollinations.ai/*' => Http::sequence()->push($jpg,200,['Content-Type'=>'image/jpeg'])->push('{}',402)]);
  $this->assertSame('pollinations', GeminiImage::provider());
  $this->assertTrue(GeminiImage::ready());
  $super = $this->user('admin@innoparkit.com');
  $this->actingAs($super)->get('/admin/ai-image')->assertOk()->assertSee('Pollinations (free, no key)');
  $this->actingAs($super)->post('/admin/ai-image/generate',['prompt'=>'a lighthouse at dusk','aspect'=>'16:9'])
   ->assertRedirect()->assertSessionHas('success');
  Http::assertSent(fn($r)=>str_contains($r->url(),'image.pollinations.ai/prompt/')
   && str_contains($r->url(),'width=1024') && str_contains($r->url(),'height=576'));
  $media=Media::where('path','like','ai-images/%')->first();
  $this->assertNotNull($media); Storage::disk('public')->assertExists($media->path);
  // 45s pacing: 402 gives friendly wait message
  $this->actingAs($super)->post('/admin/ai-image/generate',['prompt'=>'another image'])
   ->assertSessionHas('error');
  $this->assertStringContainsString('45 seconds', session('error'));
 }

 public function test_cloudflare_provider_and_settings_token_encrypted(): void {
  Storage::fake('public');
  $jpg = "\xFF\xD8\xFF\xE0".str_repeat('y',2000);
  Http::fake(['api.cloudflare.com/*' => Http::response(['success'=>true,'result'=>['image'=>base64_encode($jpg)]],200)]);
  $super = $this->user('admin@innoparkit.com');
  $this->actingAs($super)->put('/admin/settings',['_tab'=>'ai','ai_image_provider'=>'cloudflare',
   'cloudflare_account_id'=>'acct123','cloudflare_api_token'=>'cf-secret-token',
   'ai_image_enabled'=>'1','show_ai_image_home'=>'1'])->assertRedirect();
  $this->assertSame('cloudflare', GeminiImage::provider());
  $this->assertTrue(GeminiImage::ready());
  $this->assertArrayNotHasKey('cloudflare_api_token', Setting::allKeyed());
  $this->actingAs($super)->get('/admin/settings?tab=ai')->assertOk()->assertDontSee('cf-secret-token');
  $this->actingAs($super)->post('/admin/ai-image/generate',['prompt'=>'flux cat','aspect'=>'1:1'])
   ->assertRedirect()->assertSessionHas('success');
  Http::assertSent(fn($r)=>$r->hasHeader('Authorization','Bearer cf-secret-token')
   && str_contains($r->url(),'accounts/acct123/ai/run/@cf/black-forest-labs/flux-1-schnell'));
  $this->assertSame(1, Media::where('path','like','ai-images/%')->count());
 }

 public function test_homepage_latest_only_and_ai_gallery_page(): void {
  Storage::fake('public');
  foreach (['first prompt image','second prompt image','latest prompt image'] as $i=>$cap) {
   Storage::disk('public')->put('ai-images/2026/12/img'.$i.'.jpg','x');
   Media::create(['path'=>'ai-images/2026/12/img'.$i.'.jpg','name'=>'img'.$i.'.jpg','caption'=>$cap]);
  }
  // Homepage: only the latest, with spacing surface + gallery link
  $home = $this->get('/')->assertOk()
   ->assertSee('ip-ai-sec',false)->assertSee('Latest AI Creation')
   ->assertSee('latest prompt image')->assertSee('View AI Gallery')
   ->assertSee(route('ai-gallery'),false);
  $home->assertDontSee('first prompt image')->assertDontSee('second prompt image');
  // Gallery public by default: all images, newest first
  $this->get('/ai-gallery')->assertOk()->assertSee('AI Gallery')
   ->assertSee('latest prompt image')->assertSee('second prompt image')->assertSee('first prompt image');
  $media = Media::where('path','like','ai-images/%')->latest()->first();
  $this->get('/ai-image/'.$media->id.'/download')->assertOk();
  // Private gallery: guest -> login, viewer (no ai-image.view) -> 403, writer -> ok
  Setting::set('ai_gallery_public','0');
  $this->get('/ai-gallery')->assertRedirect(route('login'));
  $viewer = $this->user('neo@innoparkit.com');
  $this->actingAs($viewer)->get('/ai-gallery')->assertForbidden();
  $writer = User::create(['name'=>'W3','email'=>'w3@test.com','password'=>bcrypt('password'),'is_active'=>true]);
  $writer->assignRole('Writer');
  $this->actingAs($writer)->get('/ai-gallery')->assertOk()->assertSee('latest prompt image');
  // Settings toggle saves
  $super = $this->user('admin@innoparkit.com');
  $this->actingAs($super)->get('/admin/settings?tab=ai')->assertOk()->assertSee('AI Gallery page is public');
  $this->actingAs($super)->put('/admin/settings',['_tab'=>'ai','ai_gallery_public'=>'1',
   'ai_image_enabled'=>'1','show_ai_image_home'=>'1'])->assertRedirect();
  $this->assertSame('1', Setting::get('ai_gallery_public'));
  $this->get('/ai-gallery')->assertOk();
 }

 public function test_ai_section_under_hero_and_follows_theme(): void {
  $html = $this->get('/')->assertOk()->getContent();
  // Directly under hero slider, before services/quote sections
  $this->assertLessThan(strpos($html,'ai-image-generator'), strpos($html,'id="ipHero"'));
  $this->assertLessThan(strpos($html,'id="quote"'), strpos($html,'ai-image-generator'));
  // Theme variables drive panel/section, not hardcoded palette
  foreach (['var(--theme-hero-start)','var(--theme-section-alt)','var(--theme-bg-dark)',
            'var(--theme-gradient-start)','calc(var(--theme-radius)*1.6)','ai-gen-btn'] as $n)
   $this->assertStringContainsString($n,$html,"missing theme hook $n");
  // A preset + outline buttons + compact density render without conflict
  foreach (Theme::PRESETS[1]['colors'] as $k=>$v) Setting::set('theme_'.$k,$v);
  Setting::set('theme_button_style','outline');
  Setting::set('theme_spacing_density','compact');
  $html = $this->get('/')->assertOk()->assertSee('ai-image-generator',false)->getContent();
  $this->assertStringContainsString('--theme-hero-start:#022c22',$html);
  $this->assertStringContainsString('--theme-section-alt:#ecfdf5',$html);
  $this->assertStringContainsString('.ip-ai-cta .ai-gen-btn{background:transparent!important',$html);
  $this->get('/ai-gallery')->assertOk()->assertSee('ip-ai-gallery',false)
   ->assertSee('--theme-hero-start:#022c22',false);
 }
}
