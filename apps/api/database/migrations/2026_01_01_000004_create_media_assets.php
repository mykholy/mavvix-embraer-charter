<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{
  Schema::create('media_assets',function(Blueprint $t){
   $t->id();$t->string('path')->unique();$t->string('name',160);$t->string('collection',80)->nullable()->index();
   $t->json('alt')->nullable();$t->json('caption')->nullable();$t->string('source',250)->nullable();
   $t->string('mime',40);$t->unsignedBigInteger('bytes');$t->unsignedInteger('width');$t->unsignedInteger('height');$t->string('sha256',64)->unique();$t->timestamps();
  });
  Schema::table('content_entries',fn(Blueprint $t)=>$t->string('library_image')->nullable());
 }
 public function down():void{
  Schema::table('content_entries',fn(Blueprint $t)=>$t->dropColumn('library_image'));
  Schema::dropIfExists('media_assets');
 }
};
