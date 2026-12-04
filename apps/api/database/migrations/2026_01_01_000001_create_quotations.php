<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
 Schema::create('quotations',function(Blueprint $t){$t->id();$t->foreignId('inquiry_id')->constrained()->restrictOnDelete();$t->uuid('reference')->unique();$t->string('currency',3);$t->json('items');$t->unsignedBigInteger('total_minor');$t->date('valid_until');$t->text('terms')->nullable();$t->string('status')->default('draft');$t->timestamps();});
 }
 public function down():void {Schema::dropIfExists('quotations');}
};
