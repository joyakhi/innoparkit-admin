<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('users', function (Blueprint $t) {
   $t->boolean('is_active')->default(true);
   $t->string('theme')->default('light');
   $t->timestamp('last_login_at')->nullable();
  });
  Schema::create('settings', function (Blueprint $t) {
   $t->id(); $t->string('key')->unique(); $t->text('value')->nullable(); $t->timestamps();
  });
  Schema::create('activity_logs', function (Blueprint $t) {
   $t->id(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
   $t->string('action'); $t->string('subject_type')->nullable(); $t->unsignedBigInteger('subject_id')->nullable();
   $t->text('description')->nullable(); $t->string('ip_address')->nullable(); $t->timestamps();
  });
 }
 public function down(): void {
  Schema::dropIfExists('activity_logs'); Schema::dropIfExists('settings');
  Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['is_active','theme','last_login_at']));
 }
};
