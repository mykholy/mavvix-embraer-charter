<?php
namespace Database\Seeders;
use App\Models\ContentEntry;
use Illuminate\Database\Seeder;
class EditorialSeeder extends Seeder {
 public function run():void {
 $rows=json_decode(file_get_contents(__DIR__.'/data/editorial.json'),true,512,JSON_THROW_ON_ERROR);
 foreach($rows as $r){
 [$kind,$slug,$en,$ar,$summaryEn,$summaryAr]=$r;
 $sections=count($r)>6?[['type'=>'text','title'=>['en'=>$r[6],'ar'=>$r[7]],'body'=>['en'=>$r[8],'ar'=>$r[9]]]]:[];
 ContentEntry::firstOrCreate(['kind'=>$kind,'slug'=>$slug],['title'=>['en'=>$en,'ar'=>$ar],'summary'=>['en'=>$summaryEn,'ar'=>$summaryAr],'sections'=>$sections,'status'=>'published','featured'=>false]);
 }
 }
}
