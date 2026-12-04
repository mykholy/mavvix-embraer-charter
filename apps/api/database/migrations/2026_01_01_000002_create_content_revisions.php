<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration{
 public function up():void{Schema::create('content_revisions',function(Blueprint $t){$t->id();$t->foreignId('content_entry_id')->constrained()->cascadeOnDelete();$t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();$t->json('snapshot');$t->timestamps();});}
 public function down():void{Schema::dropIfExists('content_revisions');}
};