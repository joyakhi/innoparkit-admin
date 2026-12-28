<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('media')) Schema::create('media', function (Blueprint $t) {
   $t->id(); $t->string('path')->unique(); $t->string('name')->nullable();
   $t->string('mime')->nullable(); $t->unsignedBigInteger('size')->nullable();
   $t->string('caption')->nullable(); $t->timestamps();
  });
  if (!Schema::hasTable('post_photos')) Schema::create('post_photos', function (Blueprint $t) {
   $t->id(); $t->foreignId('post_id')->constrained()->cascadeOnDelete();
   $t->foreignId('media_id')->nullable()->constrained()->nullOnDelete();
   $t->string('path'); $t->string('caption')->nullable();
   $t->integer('sort_order')->default(0); $t->timestamps();
  });
 }
 public function down(): void {
  Schema::dropIfExists('post_photos'); Schema::dropIfExists('media');
 }
};
