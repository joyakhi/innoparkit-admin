<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, Media, Post, Setting};
use App\Services\GeminiImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
class AiImageController extends Controller {
 public function index(Request $request) {
  abort_unless(auth()->user()->can('ai-image.view'), 403);
  $generated = $request->integer('generated')
   ? Media::where('path','like','ai-images/%')->find($request->integer('generated')) : null;
  return view('admin.ai-image.index', [
   'hasKey' => GeminiImage::ready(),
   'provider' => GeminiImage::provider(),
   'providerLabel' => GeminiImage::providerLabel(),
   'setupMessage' => GeminiImage::setupMessage(),
   'enabled' => GeminiImage::enabled(),
   'dailyLimit' => GeminiImage::dailyLimit(),
   'usedToday' => GeminiImage::usedToday('user:'.auth()->id()),
   'prefillPrompt' => (string) $request->query('prompt',''),
   'model' => GeminiImage::model(),
   'aspects' => GeminiImage::ASPECTS,
   'sizes' => GeminiImage::SIZES,
   'generated' => $generated,
   'recent' => Media::where('path','like','ai-images/%')->latest('id')->take(24)->get(),
   'posts' => Post::latest()->take(50)->get(['id','title','status']),
  ]);
 }
 public function generate(Request $request) {
  abort_unless(auth()->user()->can('ai-image.create'), 403);
  $data = $request->validate([
   'prompt' => ['required','string','min:3','max:2000'],
   'aspect' => ['nullable', Rule::in(GeminiImage::ASPECTS)],
   'size' => ['nullable', Rule::in(GeminiImage::SIZES)],
  ]);
  if (!GeminiImage::enabled())
   return back()->withInput()->with('error','AI Image Generator is disabled in Settings → AI.');
  if (!GeminiImage::ready())
   return back()->withInput()->with('error', GeminiImage::setupMessage());
  $who = 'user:'.auth()->id();
  if (GeminiImage::limitReached($who))
   return back()->withInput()->with('error','Daily limit reached ('.GeminiImage::dailyLimit().' images today). Try again tomorrow or raise the limit in Settings → AI.');
  try {
   $media = GeminiImage::generate($data['prompt'], $data['aspect'] ?? '16:9', $data['size'] ?? '1K');
  } catch (\RuntimeException $e) {
   return back()->withInput()->with('error', $e->getMessage());
  }
  GeminiImage::recordUse($who);
  ActivityLog::record('ai-image.generated', 'Generated AI image: '.$media->name);
  return redirect()->route('admin.ai-image.index', ['generated' => $media->id])
   ->with('success', 'Image generated and saved to Gallery.');
 }
 public function download(Media $media) {
  abort_unless(auth()->user()->can('ai-image.view'), 403);
  abort_unless(str_starts_with($media->path, 'ai-images/')
   && Storage::disk('public')->exists($media->path), 404);
  return Storage::disk('public')->download($media->path, $media->name ?: basename($media->path));
 }
 public function useFeatured(Request $request, Media $media) {
  abort_unless(auth()->user()->can('ai-image.edit') && auth()->user()->can('posts.edit'), 403);
  abort_unless(str_starts_with($media->path, 'ai-images/'), 404);
  $data = $request->validate(['post_id' => ['required','integer','exists:posts,id']]);
  $post = Post::findOrFail($data['post_id']);
  $post->update(['featured_image' => $media->path,
   'image_description' => $post->image_description ?: $media->caption]);
  ActivityLog::record('ai-image.featured', 'Set AI image as featured for: '.$post->title);
  return back()->with('success', 'Featured image set for “'.$post->title.'”.');
 }
 public function destroy(Media $media) {
  abort_unless(auth()->user()->can('ai-image.delete'), 403);
  abort_unless(str_starts_with($media->path, 'ai-images/'), 404);
  Storage::disk('public')->delete($media->path);
  $media->delete();
  return back()->with('success', 'AI image deleted.');
 }
 /** AI Gallery page: public when Settings -> AI allows it, otherwise
     only users with ai-image.view (admin/editor/writer). */
 public function gallery() {
  $public = Setting::get('ai_gallery_public','1') === '1';
  if (!$public && !(auth()->check() && auth()->user()->can('ai-image.view'))) {
   if (!auth()->check()) return redirect()->route('login');
   abort(403);
  }
  return view('frontend.ai-gallery', [
   'images' => Media::where('path','like','ai-images/%')->latest('id')->paginate(24),
   'public' => $public,
  ]);
 }
 /** Public homepage generation — only when Settings → AI allows guests. */
 public function guestGenerate(Request $request) {
  abort_unless(GeminiImage::guestAllowed(), 403);
  $data = $request->validate([
   'prompt' => ['required','string','min:3','max:2000'],
   'aspect' => ['nullable', Rule::in(GeminiImage::ASPECTS)],
   'size' => ['nullable', Rule::in(GeminiImage::SIZES)],
  ]);
  $back = redirect()->to(url('/').'#ai-image-generator');
  if (!GeminiImage::ready())
   return $back->with('error','AI image generation is not set up yet. Please try again later.');
  $who = auth()->check() ? 'user:'.auth()->id() : 'guest:'.$request->ip();
  if (GeminiImage::limitReached($who))
   return $back->with('error','Daily limit reached ('.GeminiImage::dailyLimit().' images today). Try again tomorrow.');
  try {
   $media = GeminiImage::generate($data['prompt'], $data['aspect'] ?? '16:9', $data['size'] ?? '1K');
  } catch (\RuntimeException $e) {
   return $back->with('error', $e->getMessage());
  }
  GeminiImage::recordUse($who);
  ActivityLog::record('ai-image.generated', 'Generated AI image ('.(auth()->check()?'user':'guest').'): '.$media->name);
  return $back->with('success','Your AI image is ready!')
   ->with('ai_generated_id', $media->id);
 }
 public function guestDownload(Media $media) {
  abort_unless(GeminiImage::guestAllowed() || Setting::get('ai_gallery_public','1') === '1' || (auth()->check() && auth()->user()->can('ai-image.view')), 403);
  abort_unless(str_starts_with($media->path, 'ai-images/')
   && Storage::disk('public')->exists($media->path), 404);
  return Storage::disk('public')->download($media->path, $media->name ?: basename($media->path));
 }
}
