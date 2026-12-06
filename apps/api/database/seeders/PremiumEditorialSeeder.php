<?php
namespace Database\Seeders;
use App\Models\ContentEntry;
use Illuminate\Database\Seeder;
class PremiumEditorialSeeder extends Seeder{
 public function run():void{
  $legacy=[];
  foreach(json_decode(file_get_contents(__DIR__.'/data/editorial.json'),true,512,JSON_THROW_ON_ERROR) as $r)
   $legacy[$r[0].':'.$r[1]]=count($r)>6?[['type'=>'text','title'=>['en'=>$r[6],'ar'=>$r[7]],'body'=>['en'=>$r[8],'ar'=>$r[9]]]]:[];
  foreach(json_decode(file_get_contents(__DIR__.'/data/extended-editorial.json'),true,512,JSON_THROW_ON_ERROR) as $r)
   $legacy[$r['kind'].':'.$r['slug']]=$r['sections'];
  foreach(json_decode(file_get_contents(__DIR__.'/data/premium-editorial.json'),true,512,JSON_THROW_ON_ERROR) as [$kind,$slug,$t1,$a1,$b1,$ba1,$t2,$a2,$b2,$ba2]){
   $entry=ContentEntry::where('kind',$kind)->where('slug',$slug)->first();
   $original=$legacy[$kind.':'.$slug]??null;
   if(!$entry||$entry->status!=='published'||$original===null||$entry->sections!=$original)continue;
   $sections=$entry->sections;
   $sections[]=['type'=>'editorial','title'=>['en'=>$t1,'ar'=>$a1],'body'=>['en'=>$b1,'ar'=>$ba1],'theme'=>'light','width'=>'narrow','enabled'=>true,'visibility'=>'all'];
   $sections[]=['type'=>'text','title'=>['en'=>$t2,'ar'=>$a2],'body'=>['en'=>$b2,'ar'=>$ba2],'theme'=>'soft','width'=>'narrow','enabled'=>true,'visibility'=>'all'];
   $entry->update(['sections'=>$sections]);
  }
 }
}
