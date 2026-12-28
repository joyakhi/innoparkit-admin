<?php
namespace Tests\Feature;
use App\Models\{Media, Post, Setting, User};
use App\Services\GeminiImage;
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
  Http::fake();
  $super = $this->user('admin@innoparkit.com');
  $this->actingAs($super)->get('/admin/ai-image')->assertOk()
   ->assertSee('No Gemini API key saved yet')->assertSee('aistudio.google.com/apikey');
  $this->actingAs($super)->post('/admin/ai-image/generate', ['prompt' => 'a cat'])
   ->assertRedirect()->assertSessionHas('error');
  Http::assertNothingSent();
  $this->assertSame(0, Media::where('path','like','ai-images/%')->count());
 }

 public function test_settings_ai_tab_saves_key_encrypted_never_exposed(): void {
  $super = $this->user('admin@innoparkit.com');
  $this->actingAs($super)->get('/admin/settings?tab=ai')->assertOk()
   ->assertSee('AI Image Generator (Gemini)')->assertSee('Daily Limit per User')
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
  GeminiImage::saveKey('test-secret-key-123');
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
  GeminiImage::saveKey('test-secret-key-123');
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
   ->assertSee('Create Stunning Images with AI')->assertSee('Log in to generate');
  Setting::set('show_ai_image_home', '0');
  $this->get('/')->assertOk()->assertDontSee('ai-image-generator', false);
  Setting::set('show_ai_image_home', '1');
  Setting::set('ai_image_home_heading', 'Make Images with AI');
  Setting::set('ai_image_home_button', 'Create Now');
  // guest not allowed yet
  $this->post('/ai-image/generate', ['prompt' => 'a cat'])->assertForbidden();
  Setting::set('ai_image_guest_allowed', '1');
  GeminiImage::saveKey('test-secret-key-123');
  $this->fakeGemini();
  $this->get('/')->assertOk()->assertSee('Make Images with AI')->assertSee('Create Now')
   ->assertDontSee('Log in to generate');
  $this->post('/ai-image/generate', ['prompt' => 'A cat astronaut', 'aspect' => '1:1'])
   ->assertRedirect()->assertSessionHas('ai_generated_id');
  $media = Media::where('path','like','ai-images/%')->first();
  $this->assertNotNull($media);
  $this->get('/ai-image/'.$media->id.'/download')->assertOk();
 }
}
