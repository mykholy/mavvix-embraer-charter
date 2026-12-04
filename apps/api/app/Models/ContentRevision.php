<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ContentRevision extends Model {
 protected $fillable=['snapshot','user_id'];
 protected function casts():array{return ['snapshot'=>'array'];}
 public function contentEntry(){return $this->belongsTo(ContentEntry::class);}
 public function restoreDraft():void{
  $entry=$this->contentEntry;
  \Illuminate\Support\Facades\Gate::authorize('update',$entry);
  $snapshot=$this->snapshot;
  foreach(['title','summary','sections','seo','metadata'] as $field) if(isset($snapshot[$field])&&is_string($snapshot[$field]))$snapshot[$field]=json_decode($snapshot[$field],true,512,JSON_THROW_ON_ERROR);
  unset($snapshot['kind'],$snapshot['slug']);
  $snapshot['status']='draft';
  \Illuminate\Support\Facades\DB::transaction(fn()=>$entry->update($snapshot));
 }
}
