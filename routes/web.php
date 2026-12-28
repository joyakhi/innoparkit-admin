<?php
use App\Http\Controllers\Admin\{ActivityLogController, AdSpaceController, CategoryController, DashboardController, MessageController, NewsletterController, PermissionController, PortfolioController, PostController, ProfileController, RoleController, SeoToolsController, SettingsController, TestimonialController, UserController};
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Frontend\{BlogController, HomeController};
use Illuminate\Support\Facades\Route;

// Public frontend: tech solution company + blog
Route::get('/',[HomeController::class,'home'])->name('home');
Route::get('/services',[HomeController::class,'services'])->name('services');
Route::get('/about',[HomeController::class,'about'])->name('about');
Route::get('/contact',[HomeController::class,'contact'])->name('contact');
Route::post('/contact',[HomeController::class,'sendMessage'])->name('contact.send')->middleware('throttle:10,1');
Route::post('/newsletter',[HomeController::class,'subscribe'])->name('newsletter.subscribe')->middleware('throttle:10,1');
Route::get('/blog',[BlogController::class,'index'])->name('blog.index');
Route::get('/blog/category/{category:slug}',[BlogController::class,'category'])->name('blog.category');
Route::get('/blog/tag/{tag:slug}',[BlogController::class,'tag'])->name('blog.tag');
Route::get('/sitemap.xml',[SeoToolsController::class,'serveSitemap'])->name('sitemap');
Route::get('/cron/update-sitemap',[SeoToolsController::class,'cronSitemap'])->name('cron.sitemap');
Route::get('/blog/{post:slug}',[BlogController::class,'show'])->name('blog.show');

Route::middleware('guest')->group(function () {
 Route::get('/login',[AuthController::class,'showLogin'])->name('login');
 Route::post('/login',[AuthController::class,'login']);
 Route::get('/forgot-password',[AuthController::class,'showForgot'])->name('password.request');
 Route::post('/forgot-password',[AuthController::class,'forgot'])->name('password.email');
 Route::get('/reset-password/{token}',[AuthController::class,'showReset'])->name('password.reset');
 Route::post('/reset-password',[AuthController::class,'reset'])->name('password.update');
});
Route::middleware('auth')->group(function () {
 Route::post('/logout',[AuthController::class,'logout'])->name('logout');
 Route::prefix('admin')->name('admin.')->group(function () {
  Route::get('/',[DashboardController::class,'index'])->name('dashboard');
  Route::resource('posts',PostController::class)->except('show');
  Route::resource('categories',CategoryController::class)->except('show');
  Route::get('ad-spaces',[AdSpaceController::class,'index'])->name('ad-spaces.index');
  Route::put('ad-spaces/adsense',[AdSpaceController::class,'updateAdsense'])->name('ad-spaces.adsense');
  Route::put('ad-spaces/{adSpace}',[AdSpaceController::class,'update'])->name('ad-spaces.update');
  Route::resource('messages',MessageController::class)->only(['index','show','destroy']);
  Route::resource('portfolio',PortfolioController::class)->except('show');
  Route::resource('testimonials',TestimonialController::class)->except('show');
  Route::resource('newsletter',NewsletterController::class)->only(['index','destroy']);
  Route::resource('users',UserController::class);
  Route::post('users/{user}/toggle',[UserController::class,'toggle'])->name('users.toggle');
  Route::post('users-bulk',[UserController::class,'bulk'])->name('users.bulk');
  Route::resource('roles',RoleController::class);
  Route::resource('permissions',PermissionController::class)->except('show');
  Route::get('seo-tools',[SeoToolsController::class,'index'])->name('seo-tools.index');
  Route::put('seo-tools/settings',[SeoToolsController::class,'updateSettings'])->name('seo-tools.settings');
  Route::put('seo-tools/indexing',[SeoToolsController::class,'updateIndexing'])->name('seo-tools.indexing');
  Route::post('seo-tools/indexing-test',[SeoToolsController::class,'testIndexing'])->name('seo-tools.indexing-test');
  Route::put('seo-tools/analytics',[SeoToolsController::class,'updateAnalytics'])->name('seo-tools.analytics');
  Route::put('seo-tools/sitemap-settings',[SeoToolsController::class,'updateSitemapSettings'])->name('seo-tools.sitemap-settings');
  Route::post('seo-tools/sitemap-refresh',[SeoToolsController::class,'refreshSitemap'])->name('seo-tools.sitemap-refresh');
  Route::get('seo-tools/sitemap-download',[SeoToolsController::class,'downloadSitemap'])->name('seo-tools.sitemap-download');
  Route::delete('seo-tools/sitemap-delete',[SeoToolsController::class,'deleteSitemap'])->name('seo-tools.sitemap-delete');
  Route::get('settings',[SettingsController::class,'index'])->name('settings.index');
  Route::put('settings',[SettingsController::class,'update'])->name('settings.update');
  Route::get('activity-logs',[ActivityLogController::class,'index'])->name('activity.index');
  Route::get('profile',[ProfileController::class,'show'])->name('profile');
  Route::put('profile',[ProfileController::class,'update'])->name('profile.update');
  Route::put('profile/password',[ProfileController::class,'password'])->name('profile.password');
  Route::post('theme',[ProfileController::class,'theme'])->name('theme');
 });
});
