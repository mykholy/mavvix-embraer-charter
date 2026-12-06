<?php
namespace Database\Seeders;
use App\Models\SiteSetting;
use App\Models\ContentEntry;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
 public function run():void{
  SiteSetting::firstOrCreate(['key'=>'brand'],['value'=>['name'=>'Embraer Charter','tagline_en'=>'Aircraft charter, tailored to your requirements.','tagline_ar'=>'حلول تأجير الطائرات وفق متطلباتك.','logo'=>'/brand/logo.svg']]);
  SiteSetting::firstOrCreate(['key'=>'appearance'],['value'=>['primary'=>'#071426','secondary'=>'#102D4B','accent'=>'#2785C4','gold'=>'#C8A66A','background'=>'#F5F7FA','text'=>'#071426']]);
  SiteSetting::firstOrCreate(['key'=>'contact'],['value'=>[]]);
  SiteSetting::firstOrCreate(['key'=>'navigation'],['value'=>['home'=>'Home','services'=>'Services','aircraft'=>'Aircraft','about'=>'About','contact'=>'Contact']]);
  $this->call(PrivacySeeder::class);
  $entries=[
   ['page','home','Worldwide aircraft charter','تأجير الطائرات للأسواق الدولية','Air cargo and executive aviation inquiries, tailored to your requirements.','استفسارات تأجير طائرات الشحن وطيران رجال الأعمال وفق متطلباتك.'],
   ['page','about','About Embraer Charter','عن إمبراير شارتر','Based in Egypt, the company targets international aircraft charter inquiries.','شركة مقرها مصر وتستهدف استقبال طلبات تأجير الطائرات من الأسواق الدولية.'],
   ['page','contact','Contact and inquiries','التواصل والاستفسارات','Tell us about your charter requirements using the inquiry form.','أرسل متطلبات التأجير عبر نموذج الاستفسار.'],
   ['service','heavy-cargo','Heavy cargo charter','تأجير طائرات الشحن الثقيل','Submit requirements for large commercial cargo movements. Aircraft options depend on availability and approvals.','أرسل متطلبات نقل الشحنات التجارية الكبيرة. تخضع خيارات الطائرات للتوافر والموافقات.'],
   ['service','specialized-cargo','Specialized cargo charter','تأجير طائرات الشحن المتخصص','Describe the commercial shipment and handling requirements for review.','وضح طبيعة الشحنة التجارية ومتطلبات المناولة للمراجعة.'],
   ['service','private-jet','Private jet charter','تأجير الطائرات الخاصة','Request private aviation options for your preferred itinerary.','اطلب خيارات الطيران الخاص لرحلتك المطلوبة.'],
   ['service','business-aviation','Business aviation','طيران رجال الأعمال','Submit an executive travel inquiry for review.','أرسل استفسار رحلة رجال الأعمال للمراجعة.'],
   ['service','aircraft-charter','Aircraft charter','تأجير الطائرات','Request an aircraft option appropriate to your commercial or private journey.','اطلب خيار طائرة مناسب لرحلتك التجارية أو الخاصة.'],
   ['service','international','International inquiries','الاستفسارات الدولية','Inquiries are welcomed from international markets; operations remain subject to approvals.','نستقبل الاستفسارات من الأسواق الدولية، وتخضع العمليات للموافقات اللازمة.'],
   ['aircraft','il-76','Ilyushin IL-76','إليوشن IL-76','Cargo aircraft type mentioned by the company. Variant, ownership, availability and specifications are not verified.','نوع طائرات شحن ذكرته الشركة. لم يتم التحقق من الطراز الفرعي أو الملكية أو التوافر أو المواصفات.'],
   ['aircraft','hercules','Hercules family','عائلة هيركوليز','Cargo aircraft family mentioned by the company; civil options are subject to legal and operational review.','عائلة طائرات شحن ذكرتها الشركة؛ تخضع الخيارات المدنية للمراجعة القانونية والتشغيلية.'],
   ['aircraft','private-jets','Private and business jets','الطائرات الخاصة وطائرات رجال الأعمال','Aircraft category for executive travel inquiries. Specific aircraft are subject to availability and review.','فئة طائرات لاستفسارات رحلات رجال الأعمال. تخضع الطائرات المحددة للتوافر والمراجعة.'],
   ['faq','availability','Is aircraft availability guaranteed?','هل توافر الطائرات مضمون؟','No. Availability, operator approval and applicable regulations must be assessed for each inquiry.','لا. يجب تقييم التوافر وموافقة المشغل واللوائح المعمول بها لكل استفسار.'],
   ['faq','booking','Is an inquiry a reservation?','هل الاستفسار حجز مؤكد؟','No. An inquiry requests a review, not a confirmed reservation.','لا. الاستفسار طلب للمراجعة وليس حجزاً مؤكداً.'],
  ];
  foreach($entries as [$kind,$slug,$en,$ar,$sen,$sar])ContentEntry::firstOrCreate(['kind'=>$kind,'slug'=>$slug],['title'=>['en'=>$en,'ar'=>$ar],'summary'=>['en'=>$sen,'ar'=>$sar],'status'=>'published','featured'=>in_array($kind,['service','aircraft']),'sections'=>[]]);
  $this->call(EditorialSeeder::class);
  $this->call(ExtendedEditorialSeeder::class);
  $this->call(HomepageSeeder::class);
  $this->call(HeroSeeder::class);
  $this->call(DetailContentSeeder::class);
  $this->call(PremiumEditorialSeeder::class);
  $this->call(ChromeSeeder::class);
  $this->call(VisualAssetSeeder::class);
  $this->call(AdditionalVisualSeeder::class);
  $this->call(PreviewVisualSeeder::class);
 }
}
