<?php
namespace Database\Seeders;
use App\Models\ContentEntry;
use Illuminate\Database\Seeder;
class HomepageSeeder extends Seeder {
 public function run():void {
  $home=ContentEntry::where('kind','page')->where('slug','home')->firstOrFail();
  $previous=$home->sections??[];
  // Only upgrade the original seeded layout; never replace a customized layout or a draft.
  $legacy=[
 ['type'=>'coverage','enabled'=>true],
 ['type'=>'process','enabled'=>true],
 ['type'=>'industries','title'=>['en'=>'Industries we welcome','ar'=>'القطاعات التي نستقبل استفساراتها'],'body'=>['en'=>'Commercial and executive aviation inquiries are reviewed individually.','ar'=>'تُراجع استفسارات الطيران التجاري وطيران رجال الأعمال بصورة فردية.'],'theme'=>'soft','enabled'=>true,'width'=>'wide'],
 ['type'=>'articles','title'=>['en'=>'Aviation insights','ar'=>'رؤى الطيران'],'body'=>['en'=>'Understand charter inquiries, quotations and responsible information sharing.','ar'=>'تعرف على استفسارات التأجير وعروض الأسعار ومشاركة المعلومات بصورة مسؤولة.'],'enabled'=>true,'width'=>'wide'],
 ['type'=>'responsibility','enabled'=>true]
 ];
  if($home->status!=='published'||($previous&&$previous!=$legacy))return;
  $block=fn($type,$en,$ar,$bodyEn='',$bodyAr='',$theme='light')=>['type'=>$type,'title'=>['en'=>$en,'ar'=>$ar],'body'=>['en'=>$bodyEn,'ar'=>$bodyAr],'theme'=>$theme,'enabled'=>true,'width'=>'wide','visibility'=>'all'];
  $home->update(['sections'=>[
   $block('quick','What are you looking for?','ما الخدمة التي تبحث عنها؟'),
   $block('editorial','Precision in air cargo. Clarity in private aviation.','الدقة في الشحن الجوي والوضوح في الطيران الخاص.','Based in Egypt, Embraer Charter welcomes international commercial and executive aviation inquiries for review.','انطلاقاً من مصر، ترحب إمبراير شارتر باستفسارات الطيران التجاري وطيران رجال الأعمال الدولية للمراجعة.'),
   $block('services','Charter solutions','حلول التأجير','','','soft'),
   $block('aircraft','Explore aircraft categories','استكشف فئات الطائرات','Aircraft types are for inquiry reference, not an owned or available fleet.','الأنواع لأغراض الاستفسار وليست أسطولاً مملوكاً أو متاحاً.'),
   $block('coverage','Beyond borders.','استفسارات عبر الحدود','International inquiries are welcomed. This does not represent confirmed operating coverage or aircraft availability.','نرحب بالاستفسارات من الأسواق الدولية. لا يمثل ذلك تأكيداً لتغطية تشغيلية أو توافر الطائرات.','dark'),
   $block('process','From inquiry to assessed options','من الاستفسار إلى مراجعة الخيارات','Final arrangements remain subject to the required approvals.','تخضع الترتيبات النهائية للموافقات المطلوبة.','soft'),
   $block('industries','Industries we welcome','القطاعات التي نستقبل استفساراتها','Commercial and executive aviation inquiries are reviewed individually.','تُراجع استفسارات الطيران التجاري وطيران رجال الأعمال بصورة فردية.','soft'),
   $block('articles','Aviation insights','رؤى الطيران','Understand charter inquiries, quotations and responsible information sharing.','تعرف على استفسارات التأجير وعروض الأسعار ومشاركة المعلومات بصورة مسؤولة.'),
   $block('responsibility','Operational responsibility','المسؤولية التشغيلية','Each inquiry is assessed against aircraft availability, applicable regulations and approvals.','يتم تقييم كل استفسار وفق توافر الطائرات واللوائح والموافقات المعمول بها.'),
   $block('faq','Frequently asked questions','الأسئلة الشائعة','','','soft'),
   $block('cta','Let’s discuss your next charter inquiry.','لنتناقش حول طلب التأجير القادم.','','','dark'),
  ]]);
 }
}
