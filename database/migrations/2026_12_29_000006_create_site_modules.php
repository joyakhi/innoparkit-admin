<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('menus')) Schema::create('menus', function (Blueprint $t) {
   $t->id(); $t->string('location')->default('main')->index();
   $t->string('label'); $t->string('url')->default('#');
   $t->integer('sort_order')->default(0); $t->boolean('is_active')->default(true);
   $t->timestamps();
  });
  if (!Schema::hasTable('pages')) Schema::create('pages', function (Blueprint $t) {
   $t->id(); $t->string('title'); $t->string('slug')->unique();
   $t->longText('content')->nullable(); $t->boolean('is_published')->default(true);
   $t->boolean('show_in_footer')->default(false); $t->integer('sort_order')->default(0);
   $t->timestamps();
  });
  if (!Schema::hasTable('widgets')) Schema::create('widgets', function (Blueprint $t) {
   $t->id(); $t->string('key')->unique(); $t->string('title');
   $t->boolean('is_active')->default(true); $t->integer('sort_order')->default(0);
   $t->timestamps();
  });
  if (!Schema::hasTable('polls')) Schema::create('polls', function (Blueprint $t) {
   $t->id(); $t->string('question'); $t->boolean('is_active')->default(true);
   $t->string('show_on')->default('both'); $t->timestamps();
  });
  if (!Schema::hasTable('poll_options')) Schema::create('poll_options', function (Blueprint $t) {
   $t->id(); $t->foreignId('poll_id')->constrained()->cascadeOnDelete();
   $t->string('label'); $t->unsignedInteger('votes')->default(0); $t->timestamps();
  });
  if (!Schema::hasTable('poll_votes')) Schema::create('poll_votes', function (Blueprint $t) {
   $t->id(); $t->foreignId('poll_id')->constrained()->cascadeOnDelete();
   $t->foreignId('poll_option_id')->constrained()->cascadeOnDelete();
   $t->string('visitor_token'); $t->unique(['poll_id','visitor_token']); $t->timestamps();
  });
  if (!Schema::hasTable('writer_payouts')) Schema::create('writer_payouts', function (Blueprint $t) {
   $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
   $t->decimal('amount',10,2)->default(0); $t->string('status')->default('pending');
   $t->text('note')->nullable(); $t->timestamp('paid_at')->nullable(); $t->timestamps();
  });
  if (!Schema::hasTable('page_views')) Schema::create('page_views', function (Blueprint $t) {
   $t->id(); $t->foreignId('post_id')->constrained()->cascadeOnDelete();
   $t->string('visitor_hash',64); $t->date('viewed_on');
   $t->unique(['post_id','visitor_hash','viewed_on']);
   $t->index(['viewed_on','post_id']); $t->timestamps();
  });
  Schema::table('posts', function (Blueprint $t) {
   if (!Schema::hasColumn('posts','is_recommended')) $t->boolean('is_recommended')->default(false)->index();
   if (!Schema::hasColumn('posts','scheduled_at')) $t->timestamp('scheduled_at')->nullable()->index();
   if (!Schema::hasColumn('posts','deleted_at')) $t->softDeletes();
  });
 }
 public function down(): void {
  Schema::dropIfExists('page_views'); Schema::dropIfExists('writer_payouts'); Schema::dropIfExists('poll_votes');
  Schema::dropIfExists('poll_options'); Schema::dropIfExists('polls');
  Schema::dropIfExists('widgets'); Schema::dropIfExists('pages'); Schema::dropIfExists('menus');
 }
};
