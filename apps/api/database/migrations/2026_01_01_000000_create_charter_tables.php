<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('users',function(Blueprint $t){$t->id();$t->string('name');$t->string('email')->unique();$t->string('password');$t->string('role')->default('viewer');$t->rememberToken();$t->timestamps();});
  Schema::create('password_reset_tokens',function(Blueprint $t){$t->string('email')->primary();$t->string('token');$t->timestamp('created_at')->nullable();});
  Schema::create('site_settings',function(Blueprint $t){$t->id();$t->string('key')->unique();$t->json('value');$t->timestamps();});
  Schema::create('content_entries',function(Blueprint $t){$t->id();$t->string('kind',32);$t->string('slug',140);$t->json('title');$t->json('summary');$t->json('sections')->nullable();$t->json('seo')->nullable();$t->json('metadata')->nullable();$t->string('image')->nullable();$t->string('status')->default('draft');$t->boolean('featured')->default(false);$t->integer('sort_order')->default(0);$t->timestamps();$t->unique(['kind','slug']);$t->index(['kind','status','sort_order']);});
  Schema::create('inquiries',function(Blueprint $t){$t->id();$t->uuid('reference')->unique();$t->uuid('idempotency_key')->unique();$t->string('type',32);$t->string('name',160);$t->string('email',254)->index();$t->string('phone',40);$t->string('company',160)->nullable();$t->string('country',120)->nullable();$t->string('origin',160)->nullable();$t->string('destination',160)->nullable();$t->date('departure_date')->nullable();$t->text('requirements');$t->string('locale',2);$t->timestamp('consented_at');$t->string('status',32)->default('new')->index();$t->string('priority',16)->default('normal');$t->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();$t->timestamp('follow_up_at')->nullable();$t->text('internal_notes')->nullable();$t->timestamps();});
  Schema::create('inquiry_activities',function(Blueprint $t){$t->id();$t->foreignId('inquiry_id')->constrained()->cascadeOnDelete();$t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();$t->string('event');$t->json('details')->nullable();$t->timestamps();});
  Schema::create('notifications',function(Blueprint $t){$t->uuid('id')->primary();$t->string('type');$t->morphs('notifiable');$t->text('data');$t->timestamp('read_at')->nullable();$t->timestamps();});
 }
 public function down(): void {foreach(['notifications','inquiry_activities','inquiries','content_entries','site_settings','password_reset_tokens','users'] as $table)Schema::dropIfExists($table);}
};
