<?php
namespace Database\Seeders;
use App\Models\ContentEntry;
use Illuminate\Database\Seeder;
class DetailContentSeeder extends Seeder {
 public function run():void {
  $rows=json_decode(file_get_contents(__DIR__.'/data/detail-content.json'),true,512,JSON_THROW_ON_ERROR);
  foreach($rows as [$kind,$slug,$blocks]){
   $entry=ContentEntry::where('kind',$kind)->where('slug',$slug)->first();
   if(!$entry||$entry->status!=='published'||!empty($entry->sections))continue;
   $sections=[];
   foreach($blocks as $index=>[$en,$ar,$bodyEn,$bodyAr])$sections[]=['type'=>$index===0?'editorial':'text','title'=>['en'=>$en,'ar'=>$ar],'body'=>['en'=>$bodyEn,'ar'=>$bodyAr],'theme'=>$index%2?'soft':'light','width'=>'narrow','enabled'=>true,'visibility'=>'all'];
   if($kind==='service')$sections[]=['type'=>'process','enabled'=>true];
   $entry->update(['sections'=>$sections]);
  }
 }
}
