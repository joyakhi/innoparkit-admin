<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('sliders')) Schema::create('sliders', function (Blueprint $t) {
   $t->id(); $t->string('badge')->nullable(); $t->string('headline');
   $t->string('highlight')->nullable(); $t->text('description')->nullable();
   $t->string('cta1_text')->nullable(); $t->string('cta1_link')->nullable();
   $t->string('cta2_text')->nullable(); $t->string('cta2_link')->nullable();
   $t->string('theme')->default('navy'); $t->string('image')->nullable();
   $t->integer('sort_order')->default(0); $t->boolean('is_active')->default(true); $t->timestamps();
  });
  if (!Schema::hasTable('services')) Schema::create('services', function (Blueprint $t) {
   $t->id(); $t->string('icon')->default('code'); $t->string('title');
   $t->text('description')->nullable(); $t->integer('sort_order')->default(0);
   $t->boolean('is_active')->default(true); $t->timestamps();
  });
  if (!Schema::hasTable('faqs')) Schema::create('faqs', function (Blueprint $t) {
   $t->id(); $t->string('question'); $t->text('answer');
   $t->integer('sort_order')->default(0); $t->boolean('is_active')->default(true); $t->timestamps();
  });
  if (!Schema::hasTable('comments')) Schema::create('comments', function (Blueprint $t) {
   $t->id(); $t->foreignId('post_id')->constrained()->cascadeOnDelete();
   $t->foreignId('parent_id')->nullable()->constrained('comments')->cascadeOnDelete();
   $t->string('name'); $t->string('email')->nullable(); $t->text('body');
   $t->string('status')->default('pending')->index(); $t->string('ip',45)->nullable(); $t->timestamps();
  });
  if (!Schema::hasTable('reactions')) Schema::create('reactions', function (Blueprint $t) {
   $t->id(); $t->foreignId('post_id')->constrained()->cascadeOnDelete();
   $t->string('type',20); $t->string('visitor_token',64); $t->timestamps();
   $t->unique(['post_id','visitor_token']);
  });
 }
 public function down(): void {
  Schema::dropIfExists('reactions'); Schema::dropIfExists('comments');
  Schema::dropIfExists('faqs'); Schema::dropIfExists('services'); Schema::dropIfExists('sliders');
 }
};
