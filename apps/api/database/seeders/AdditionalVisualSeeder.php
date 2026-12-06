<?php
namespace Database\Seeders;
use App\Models\{MediaAsset,ContentEntry,SiteSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{Storage,DB};
class AdditionalVisualSeeder extends Seeder{
 public function run():void{
  $root=getenv('CHARTER_MEDIA_IMPORT_DIR');
  if(!$root||!is_file($root.'/manifest.json'))throw new \RuntimeException('Set CHARTER_MEDIA_IMPORT_DIR to the extracted media pack.');
  $rows=json_decode(file_get_contents($root.'/manifest.json'),true,512,JSON_THROW_ON_ERROR);
  if(!is_array($rows)||count($rows)<1||count($rows)>100)throw new \RuntimeException('Invalid image manifest.');
  $disk=Storage::disk('public');$count=0;
  foreach($rows as $row){
   $file=$row['file']??'';
   if(!preg_match('/^mavvix-concept-[a-z0-9-]+\.webp$/D',$file))throw new \RuntimeException('Invalid image filename.');
   $source=$root.'/assets/'.$file;
   if(!is_file($source)||filesize($source)>5*1024*1024)throw new \RuntimeException('Missing or oversized image: '.$file);
   $data=file_get_contents($source);$hash=hash('sha256',$data);
   if(!hash_equals($row['sha256']??'',$hash))throw new \RuntimeException('Checksum mismatch: '.$file);
   $info=@getimagesizefromstring($data);if(!$info||$info['mime']!=='image/webp')throw new \RuntimeException('Invalid WebP: '.$file);
   $path='content/library/'.$file;
   $asset=MediaAsset::where('sha256',$hash)->first();
   if(!$asset){
    if($disk->exists($path)&&hash('sha256',$disk->get($path))!==$hash)throw new \RuntimeException('Image path collision: '.$path);
    if(!$disk->exists($path)&&!$disk->put($path,$data))throw new \RuntimeException('Image write failed: '.$path);
    $asset=MediaAsset::firstOrCreate(['path'=>$path],['name'=>$row['name'],'collection'=>'Additional aviation concepts','alt'=>['en'=>$row['name'],'ar'=>$row['ar']],'caption'=>['en'=>'AI-generated illustration, not actual company operations.','ar'=>'صورة توضيحية مولدة، لا تمثل عمليات الشركة الفعلية.'],'source'=>'AI-generated conceptual image; cropped from a multi-panel sheet.']);
   }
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
