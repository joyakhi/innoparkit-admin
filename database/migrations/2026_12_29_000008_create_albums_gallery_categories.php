<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('gallery_categories')) Schema::create('gallery_categories',function(Blueprint $t){$t->id();$t->string('name');$t->string('slug')->unique();$t->timestamps();});
  if (!Schema::hasTable('albums')) Schema::create('albums',function(Blueprint $t){$t->id();$t->foreignId('gallery_category_id')->nullable()->constrained('gallery_categories')->nullOnDelete();$t->string('name');$t->string('slug')->unique();$t->text('description')->nullable();$t->timestamps();});
  if (Schema::hasTable('media') && !Schema::hasColumn('media','album_id')) Schema::table('media',function(Blueprint $t){$t->foreignId('album_id')->nullable()->constrained('albums')->nullOnDelete();});
 }
 public function down(): void { Schema::dropIfExists('albums'); Schema::dropIfExists('gallery_categories'); }
};
