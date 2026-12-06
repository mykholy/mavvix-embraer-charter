<?php
namespace Database\Seeders;
use App\Models\{MediaAsset,ContentEntry,SiteSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{Storage,DB};
class VisualAssetSeeder extends Seeder{
 public function run():void{
  $assets=[
   'cargo'=>['cargo-hero.avif','Cargo aviation concept','مشهد توضيحي للطيران التجاري'],
   'private'=>['private-jet.avif','Executive aviation concept','مشهد توضيحي للطيران الخاص'],
  ];
  $registered=[];
  $disk=Storage::disk('public');
  foreach($assets as $key=>[$file,$name,$ar]){
   $source=base_path('../web/public/brand/'.$file);
   if(!is_file($source))throw new \RuntimeException('Bundled hero asset missing: '.$file);
   $data=file_get_contents($source);$hash=hash('sha256',$data);
   $existing=MediaAsset::where('sha256',$hash)->first();
   if($existing){
    if(!$disk->exists($existing->path)&&!$disk->put($existing->path,$data))throw new \RuntimeException('Unable to restore bundled media.');
    if(hash('sha256',$disk->get($existing->path))!==$hash)throw new \RuntimeException('Registered hero asset mismatch.');
    $registered[$key]=$existing->path;continue;
   }
   $path='content/library/mavvix-'.$file;
   if($disk->exists($path)&&hash('sha256',$disk->get($path))!==$hash)throw new \RuntimeException('Media path collision: '.$path);
   if(!$disk->exists($path)&&!$disk->put($path,$data))throw new \RuntimeException('Unable to import bundled media.');
   $asset=MediaAsset::firstOrCreate(['path'=>$path],['name'=>$name,'collection'=>'Aviation concepts','alt'=>['en'=>$name,'ar'=>$ar],'caption'=>['en'=>'AI-generated illustration; not an actual company aircraft.','ar'=>'صورة توضيحية مولدة بالذكاء الاصطناعي، وليست طائرة مملوكة للشركة.'],'source'=>'Original AI-generated concept by Mavvix Software; not verified operational photography.']);
   $registered[$key]=$asset->path;
  }
  if(count($registered)!==2)return;
  $groups=[
   'visual_defaults_v1'=>['service'=>['heavy-cargo'=>'cargo','specialized-cargo'=>'cargo','private-jet'=>'private','business-aviation'=>'private'],'aircraft'=>['private-jets'=>'private']],
   'visual_defaults_article_v1'=>['article'=>['private-aviation-inquiries'=>'private']],
  ];
  foreach($groups as $marker=>$map)DB::transaction(function()use($registered,$marker,$map){
   if(SiteSetting::where('key',$marker)->exists())return;
   foreach($map as $kind=>$entries)foreach($entries as $slug=>$key){
    $entry=ContentEntry::where('kind',$kind)->where('slug',$slug)->first();
    if($entry&&$entry->status==='published'&&!$entry->image&&!$entry->library_image)$entry->update(['library_image'=>$registered[$key]]);
   }
   SiteSetting::firstOrCreate(['key'=>$marker],['value'=>['applied'=>true]]);
  });
 }
}
