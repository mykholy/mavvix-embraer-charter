<?php
namespace Database\Seeders;
use App\Models\ContentEntry;
use Illuminate\Database\Seeder;
class HomepageSeeder extends Seeder{
 public function run():void{
 $home=ContentEntry::where('kind','page')->where('slug','home')->firstOrFail();
 if(!empty($home->sections))return;
 $home->update(['sections'=>[
 ['type'=>'coverage','enabled'=>true],
 ['type'=>'process','enabled'=>true],
 ['type'=>'industries','title'=>['en'=>'Industries we welcome','ar'=>'القطاعات التي نستقبل استفساراتها'],'body'=>['en'=>'Commercial and executive aviation inquiries are reviewed individually.','ar'=>'تُراجع استفسارات الطيران التجاري وطيران رجال الأعمال بصورة فردية.'],'theme'=>'soft','enabled'=>true,'width'=>'wide'],
 ['type'=>'articles','title'=>['en'=>'Aviation insights','ar'=>'رؤى الطيران'],'body'=>['en'=>'Understand charter inquiries, quotations and responsible information sharing.','ar'=>'تعرف على استفسارات التأجير وعروض الأسعار ومشاركة المعلومات بصورة مسؤولة.'],'enabled'=>true,'width'=>'wide'],
 ['type'=>'responsibility','enabled'=>true]
 ]]);
 }
}
