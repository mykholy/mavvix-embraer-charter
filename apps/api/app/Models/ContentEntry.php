<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ContentEntry extends Model {
 protected $fillable=['kind','slug','title','summary','sections','seo','metadata','image','status','featured','sort_order'];
 public function revisions(){return $this->hasMany(ContentRevision::class);}
 protected static function booted():void {
  static::updating(function(self $entry){
   if($entry->isDirty(['title','summary','sections','seo','image','status','sort_order','featured'])) {
    $entry->revisions()->create(['snapshot'=>collect($entry->getRawOriginal())->only(['kind','slug','title','summary','sections','seo','metadata','image','status','sort_order','featured'])->all(),'user_id'=>auth()->id()]);
   }
  });
 }
 protected function casts(): array {return ['title'=>'array','summary'=>'array','sections'=>'array','seo'=>'array','metadata'=>'array','featured'=>'boolean'];}
}
