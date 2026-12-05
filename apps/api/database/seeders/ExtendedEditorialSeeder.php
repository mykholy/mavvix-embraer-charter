<?php
namespace Database\Seeders;
use App\Models\ContentEntry;
use Illuminate\Database\Seeder;
class ExtendedEditorialSeeder extends Seeder{
 public function run():void{
  $rows=json_decode(file_get_contents(__DIR__.'/data/extended-editorial.json'),true,512,JSON_THROW_ON_ERROR);
  foreach($rows as $index=>$row){
   ContentEntry::firstOrCreate(['kind'=>$row['kind'],'slug'=>$row['slug']],['title'=>$row['title'],'summary'=>$row['summary'],'sections'=>$row['sections'],'sort_order'=>100+$index,'featured'=>false,'status'=>'published']);
  }
 }
}
