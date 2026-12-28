<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('categories', function (Blueprint $t) {
   $t->id(); $t->string('name'); $t->string('slug')->unique();
   $t->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
   $t->unsignedInteger('sort_order')->default(0); $t->timestamps();
  });
  Schema::create('tags', function (Blueprint $t) {
   $t->id(); $t->string('name'); $t->string('slug')->unique(); $t->timestamps();
  });
  Schema::create('posts', function (Blueprint $t) {
   $t->id(); $t->string('title'); $t->string('slug')->unique();
   $t->text('summary')->nullable(); $t->longText('content')->nullable();
   $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
   $t->foreignId('subcategory_id')->nullable()->constrained('categories')->nullOnDelete();
   $t->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
   $t->string('featured_image')->nullable(); $t->string('image_description')->nullable();
   $t->string('keywords')->nullable();
   $t->string('status')->default('draft')->index();
   $t->unsignedBigInteger('pageviews')->default(0);
   $t->timestamp('published_at')->nullable(); $t->timestamps();
  });
  Schema::create('post_tag', function (Blueprint $t) {
   $t->foreignId('post_id')->constrained()->cascadeOnDelete();
   $t->foreignId('tag_id')->constrained()->cascadeOnDelete();
   $t->primary(['post_id','tag_id']);
  });
  Schema::create('ad_spaces', function (Blueprint $t) {
   $t->id(); $t->string('key')->unique(); $t->string('name');
   $t->unsignedInteger('sort_order')->default(0);
   foreach (['desktop','mobile'] as $d) {
    $t->unsignedInteger("{$d}_width")->nullable(); $t->unsignedInteger("{$d}_height")->nullable();
    $t->longText("{$d}_code")->nullable(); $t->string("{$d}_url")->nullable(); $t->string("{$d}_image")->nullable();
   }
   $t->timestamps();
  });
  Schema::create('contact_messages', function (Blueprint $t) {
   $t->id(); $t->string('name'); $t->string('email'); $t->string('subject')->nullable();
   $t->text('message'); $t->boolean('is_read')->default(false); $t->timestamps();
  });
 }
 public function down(): void {
  Schema::dropIfExists('contact_messages'); Schema::dropIfExists('ad_spaces');
  Schema::dropIfExists('post_tag'); Schema::dropIfExists('posts');
  Schema::dropIfExists('tags'); Schema::dropIfExists('categories');
 }
};
