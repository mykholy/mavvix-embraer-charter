<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{Schema,DB};
return new class extends Migration {
 public function up():void{
 Schema::table('content_entries',function(Blueprint $t){$t->json('published_payload')->nullable();$t->timestamp('published_at')->nullable()->index();});
 DB::table('content_entries')->where('status','published')->orderBy('id')->chunkById(100,function($rows){foreach($rows as $row){
 $payload=[];foreach(['kind','slug','title','summary','sections','seo','image','featured','sort_order'] as $key)$payload[$key]=in_array($key,['title','summary','sections','seo'])?json_decode($row->$key??'null',true,512,JSON_THROW_ON_ERROR):$row->$key;
 DB::table('content_entries')->where('id',$row->id)->update(['published_payload'=>json_encode($payload,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE),'published_at'=>now()]);
 }});
 }
 public function down():void{Schema::table('content_entries',function(Blueprint $t){$t->dropIndex(['published_at']);$t->dropColumn(['published_payload','published_at']);});}
};
