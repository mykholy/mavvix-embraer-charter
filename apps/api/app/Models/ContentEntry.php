<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
class ContentEntry extends Model {
 protected $fillable=['kind','slug','title','summary','sections','seo','metadata','image','library_image','status','featured','sort_order'];
 protected $hidden=['published_payload','metadata'];
 private const PUBLIC_FIELDS=['kind','slug','title','summary','sections','seo','image','library_image','featured','sort_order'];
 public function revisions(){return $this->hasMany(ContentRevision::class);}
 protected static function booted():void {
 static::saving(function(self $entry){
 if($entry->status==='published'){
 $entry->published_payload=$entry->only(self::PUBLIC_FIELDS);
 $entry->published_at=now();
 }elseif($entry->status==='unpublished'){
 $entry->published_payload=null;$entry->published_at=null;
 }
 });
 static::updating(function(self $entry){
 if($entry->isDirty([...self::PUBLIC_FIELDS,'status','metadata']))$entry->revisions()->create(['snapshot'=>collect($entry->getRawOriginal())->only([...self::PUBLIC_FIELDS,'status','metadata'])->all(),'user_id'=>auth()->id()]);
 });
 }
 public function publicPayload():array {return ['id'=>$this->id,...($this->published_payload??[])];}
 protected function casts():array{return ['title'=>'array','summary'=>'array','sections'=>'array','seo'=>'array','metadata'=>'array','featured'=>'boolean','published_payload'=>'array','published_at'=>'datetime'];}
}
