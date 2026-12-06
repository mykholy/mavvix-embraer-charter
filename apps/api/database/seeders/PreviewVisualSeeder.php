<?php
namespace Database\Seeders;
use App\Models\{ContentEntry,MediaAsset,SiteSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class PreviewVisualSeeder extends Seeder{
 public function run():void{
  $assignments=[
   'about'=>'mavvix-concept-aviation-hangar.webp',
   'contact'=>'mavvix-concept-business-meeting.webp',
  ];
  foreach($assignments as $slug=>$file){
   $asset=MediaAsset::where('path','content/library/'.$file)->first();
   if(!$asset)continue;
   DB::transaction(function()use($slug,$asset){
    $key='preview_page_visual_v1_'.$slug;
    if(SiteSetting::where('key',$key)->exists())return;
    $entry=ContentEntry::where('kind','page')->where('slug',$slug)->first();
    if(!$entry||$entry->status!=='published')return;
    if(!$entry->image&&!$entry->library_image)$entry->update(['library_image'=>$asset->path]);
    SiteSetting::firstOrCreate(['key'=>$key],['value'=>['applied'=>true]]);
   });
  }
 }
}
