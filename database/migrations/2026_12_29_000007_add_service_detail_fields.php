<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('services')) return;
  Schema::table('services', function (Blueprint $t) {
   if (!Schema::hasColumn('services','slug')) $t->string('slug')->nullable()->unique()->after('title');
   if (!Schema::hasColumn('services','content')) $t->longText('content')->nullable();
   if (!Schema::hasColumn('services','features')) $t->text('features')->nullable();
   if (!Schema::hasColumn('services','price_from')) $t->string('price_from')->nullable();
   if (!Schema::hasColumn('services','image')) $t->string('image')->nullable();
   if (!Schema::hasColumn('services','cta_text')) $t->string('cta_text')->nullable();
   if (!Schema::hasColumn('services','cta_link')) $t->string('cta_link')->nullable();
   if (!Schema::hasColumn('services','seo_title')) $t->string('seo_title')->nullable();
   if (!Schema::hasColumn('services','seo_description')) $t->string('seo_description',320)->nullable();
  });
 }
 public function down(): void {
  if (!Schema::hasTable('services')) return;
  Schema::table('services', function (Blueprint $t) {
   foreach (['slug','content','features','price_from','image','cta_text','cta_link','seo_title','seo_description'] as $c)
    if (Schema::hasColumn('services',$c)) $t->dropColumn($c);
  });
 }
};
