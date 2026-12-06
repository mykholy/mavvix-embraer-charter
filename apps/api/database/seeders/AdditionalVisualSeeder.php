<?php
namespace Database\Seeders;
use App\Models\{MediaAsset,ContentEntry,SiteSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{Storage,DB};
class AdditionalVisualSeeder extends Seeder{
 public function run():void{
  $root=getenv('CHARTER_MEDIA_IMPORT_DIR')?:__DIR__.'/data/media';
  if(!$root||!is_file($root.'/manifest.json'))throw new \RuntimeException('Bundled media manifest missing or external import directory invalid.');
  $rows=json_decode(file_get_contents($root.'/manifest.json'),true,512,JSON_THROW_ON_ERROR);
  if(!is_array($rows)||count($rows)<1||count($rows)>100)throw new \RuntimeException('Invalid image manifest.');
  $disk=Storage::disk('public');$count=0;$validated=[];$seen=[];
  foreach($rows as $row){
   $file=$row['file']??'';
   if(!is_string($file)||isset($seen[$file])||!preg_match('/^mavvix-concept-[a-z0-9-]+\.webp$/D',$file))throw new \RuntimeException('Invalid image filename.');
   $seen[$file]=true;
   foreach(['name','ar'] as $field)if(!is_string($row[$field]??null)||trim($row[$field])===''||mb_strlen($row[$field])>160)throw new \RuntimeException('Invalid image label: '.$file);
   $targets=$row['targets']??[];if(!is_array($targets))throw new \RuntimeException('Invalid targets: '.$file);
   foreach($targets as $target)if(!is_array($target)||count($target)!==2||!isset($target[0],$target[1])||!is_string($target[0])||!is_string($target[1])||!in_array($target[0],['page','service','aircraft','industry','region','article'],true)||!preg_match('/^[a-z0-9-]{1,140}$/D',$target[1]))throw new \RuntimeException('Invalid target: '.$file);
   $source=$root.'/assets/'.$file;
   if(!is_file($source)||filesize($source)>5*1024*1024)throw new \RuntimeException('Missing or oversized image: '.$file);
   $data=file_get_contents($source);$hash=hash('sha256',$data);
   if(!is_string($row['sha256']??null)||!hash_equals($row['sha256'],$hash))throw new \RuntimeException('Checksum mismatch: '.$file);
   $info=@getimagesizefromstring($data);if(!$info||$info['mime']!=='image/webp'||$info[0]>8000||$info[1]>8000||$info[0]*$info[1]>32000000)throw new \RuntimeException('Invalid WebP: '.$file);
   $path='content/library/'.$file;
   if($disk->exists($path)&&hash('sha256',$disk->get($path))!==$hash)throw new \RuntimeException('Image path collision: '.$path);
   $validated[]=[$row,$path,$source,$hash];
  }
  // Validate all manifest entries before mutating storage or the database.
  foreach($validated as [$row,$path,$source,$hash]){
   $data=file_get_contents($source);
   if(!is_string($data)||!hash_equals($hash,hash('sha256',$data)))throw new \RuntimeException('Image changed after validation: '.$path);
   $asset=MediaAsset::where('sha256',$hash)->first();
   if(!$asset){
    if($disk->exists($path)&&hash('sha256',$disk->get($path))!==$hash)throw new \RuntimeException('Image path collision: '.$path);
    if(!$disk->exists($path)&&!$disk->put($path,$data))throw new \RuntimeException('Image write failed: '.$path);
    $asset=MediaAsset::firstOrCreate(['path'=>$path],['name'=>$row['name'],'collection'=>'Additional aviation concepts','alt'=>['en'=>$row['name'],'ar'=>$row['ar']],'caption'=>['en'=>'AI-generated illustration, not actual company operations.','ar'=>'صورة توضيحية مولدة، لا تمثل عمليات الشركة الفعلية.'],'source'=>'AI-generated conceptual image; cropped from a multi-panel sheet.']);
   }
   if(!$disk->exists($asset->path)&&!$disk->put($asset->path,$data))throw new \RuntimeException('Unable to restore missing asset: '.$asset->path);
   if(hash('sha256',$disk->get($asset->path))!==$hash)throw new \RuntimeException('Registered asset content mismatch: '.$asset->path);
   DB::transaction(function()use($row,$asset,$hash){
    $key='visual_import_'.substr($hash,0,40);
    if(SiteSetting::where('key',$key)->exists())return;
    foreach($row['targets']??[] as [$kind,$slug]){
     $entry=ContentEntry::where('kind',$kind)->where('slug',$slug)->first();
     if($entry&&$entry->status==='published'&&!$entry->image&&!$entry->library_image)$entry->update(['library_image'=>$asset->path]);
    }
    SiteSetting::firstOrCreate(['key'=>$key],['value'=>['applied'=>true]]);
   });
   $count++;
  }
  $this->command?->info('Processed '.$count.' conceptual images.');
 }
}
