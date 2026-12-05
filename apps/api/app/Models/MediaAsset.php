<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
class MediaAsset extends Model {
 protected $fillable=['path','name','collection','alt','caption','source'];
 protected function casts():array{return ['alt'=>'array','caption'=>'array','bytes'=>'integer','width'=>'integer','height'=>'integer'];}
 protected static function booted():void{
  static::saving(function(self $asset){
   if($asset->exists){
    if($asset->isDirty('path'))throw ValidationException::withMessages(['path'=>'Media paths are immutable. Upload a new asset instead.']);
    return;
   }
   $path=$asset->path;
   if(!is_string($path)||!preg_match('~^content/library/[a-zA-Z0-9_-]+\.(png|jpe?g|webp|avif)$~i',$path))throw ValidationException::withMessages(['path'=>'Invalid media path.']);
   $disk=Storage::disk('public');
   if(!$disk->exists($path)||$disk->size($path)>5*1024*1024)throw ValidationException::withMessages(['path'=>'Image missing or larger than 5 MB.']);
   $data=$disk->get($path);
   $info=is_string($data)?@getimagesizefromstring($data):false;
   if(!$info||!in_array($info['mime'],['image/png','image/jpeg','image/webp','image/avif'],true)||$info[0]>8000||$info[1]>8000||$info[0]*$info[1]>32000000)throw ValidationException::withMessages(['path'=>'Unsupported image or dimensions.']);
   $extensions=['image/png'=>['png'],'image/jpeg'=>['jpg','jpeg'],'image/webp'=>['webp'],'image/avif'=>['avif']];
   if(!in_array(strtolower(pathinfo($path,PATHINFO_EXTENSION)),$extensions[$info['mime']],true))throw ValidationException::withMessages(['path'=>'Image extension does not match its contents.']);
   $hash=hash('sha256',$data);
   if(self::where('sha256',$hash)->exists())throw ValidationException::withMessages(['path'=>'This image is already registered. Reuse the existing asset.']);
   $asset->forceFill(['mime'=>$info['mime'],'bytes'=>strlen($data),'width'=>$info[0],'height'=>$info[1],'sha256'=>$hash]);
  });
  static::deleting(fn()=>throw ValidationException::withMessages(['path'=>'Deletion is disabled to preserve published content and revisions.']));
 }
}
