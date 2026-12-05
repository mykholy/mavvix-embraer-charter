<?php
namespace Database\Seeders;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
class HeroSeeder extends Seeder {
 public function run():void{
  SiteSetting::firstOrCreate(['key'=>'hero'],['value'=>[
   'autoplay'=>false,'interval'=>7,
   'slides'=>[
    ['enabled'=>true,'use_home'=>true,'overlay'=>85,'eyebrow_en'=>'CARGO CHARTER / EXECUTIVE AVIATION','eyebrow_ar'=>'الشحن الجوي / طيران رجال الأعمال','primary_en'=>'Request a charter quote','primary_ar'=>'اطلب عرض تأجير','primary_route'=>'quote','secondary_en'=>'Explore aircraft types','secondary_ar'=>'استكشف أنواع الطائرات','secondary_route'=>'aircraft'],
    ['enabled'=>true,'use_home'=>false,'overlay'=>85,'title_en'=>'Private aviation, tailored to your journey','title_ar'=>'طيران خاص وفق احتياجات رحلتك','summary_en'=>'Share your executive travel preferences for an individual charter inquiry.','summary_ar'=>'شارك تفضيلات سفر رجال الأعمال لتقديم استفسار تأجير مخصص.','eyebrow_en'=>'PRIVATE & BUSINESS AVIATION','eyebrow_ar'=>'الطيران الخاص وطيران رجال الأعمال','primary_en'=>'Discuss your journey','primary_ar'=>'ناقش رحلتك','primary_route'=>'private','secondary_en'=>'Explore our services','secondary_ar'=>'استكشف خدماتنا','secondary_route'=>'services']
   ]
  ]]);
 }
}
