<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('portfolio_items', function (Blueprint $t) {
   $t->id(); $t->string('title'); $t->string('category');
   $t->text('description')->nullable(); $t->string('image')->nullable();
   $t->string('url')->nullable(); $t->unsignedInteger('sort_order')->default(0); $t->timestamps();
  });
  Schema::create('testimonials', function (Blueprint $t) {
   $t->id(); $t->string('name'); $t->string('role')->nullable();
   $t->text('quote'); $t->unsignedTinyInteger('rating')->default(5);
   $t->unsignedInteger('sort_order')->default(0); $t->timestamps();
  });
  Schema::create('newsletter_subscribers', function (Blueprint $t) {
   $t->id(); $t->string('email')->unique(); $t->timestamps();
  });
 }
 public function down(): void {
  Schema::dropIfExists('newsletter_subscribers');
  Schema::dropIfExists('testimonials');
  Schema::dropIfExists('portfolio_items');
 }
};
