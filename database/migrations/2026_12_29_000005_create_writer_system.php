<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('writer_applications')) Schema::create('writer_applications', function (Blueprint $t) {
   $t->id(); $t->string('name'); $t->string('email')->index();
   $t->text('bio')->nullable(); $t->string('expertise')->nullable();
   $t->string('sample_link')->nullable(); $t->text('sample_text')->nullable();
   $t->text('social_links')->nullable();
   $t->string('status')->default('pending')->index();
   $t->text('review_note')->nullable();
   $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
   $t->timestamps();
  });
  Schema::table('users', function (Blueprint $t) {
   if (!Schema::hasColumn('users','bio')) $t->text('bio')->nullable();
   if (!Schema::hasColumn('users','expertise')) $t->string('expertise')->nullable();
   if (!Schema::hasColumn('users','social_links')) $t->text('social_links')->nullable();
  });
  Schema::table('posts', function (Blueprint $t) {
   if (!Schema::hasColumn('posts','is_slider')) $t->boolean('is_slider')->default(false)->index();
   if (!Schema::hasColumn('posts','is_featured')) $t->boolean('is_featured')->default(false)->index();
   if (!Schema::hasColumn('posts','is_breaking')) $t->boolean('is_breaking')->default(false)->index();
  });
 }
 public function down(): void {
  Schema::dropIfExists('writer_applications');
 }
};
