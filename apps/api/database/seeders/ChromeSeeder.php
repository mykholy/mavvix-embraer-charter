<?php
namespace Database\Seeders;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
class ChromeSeeder extends Seeder{
 public function run():void{
  $links=fn(array $routes)=>array_map(fn($route)=>['route'=>$route,'enabled'=>true],$routes);
  $record=SiteSetting::firstOrCreate(['key'=>'chrome'],['value'=>[
   'topbar'=>true,'sticky_header'=>true,'header_quote'=>true,'floating_contact'=>true,'footer_quote'=>true,'planning_tools'=>true,
   'topbar_en'=>'International aviation inquiries • Egypt','topbar_ar'=>'استفسارات طيران دولية • مصر',
   'brand_subtitle_en'=>'INTERNATIONAL AVIATION','brand_subtitle_ar'=>'حلول الطيران الدولي',
   'quote_en'=>'Request a quote','quote_ar'=>'طلب عرض سعر',
   'footer_title_en'=>'Explore','footer_title_ar'=>'استكشف',
   'contact_title_en'=>'Charter inquiries','contact_title_ar'=>'استفسارات التأجير',
   'header_links'=>$links(['home','services','aircraft','about','insights','contact']),
   'footer_links'=>$links(['services','aircraft','about','industries','insights','coverage','how-charter-works','tools','contact','faq','privacy']),
  ]]);
  $value=$record->value;
  $legacy=$links(['services','aircraft','about','industries','insights','coverage','how-charter-works','contact','faq','privacy']);
  if(($value['footer_links']??null)==$legacy){$value['footer_links']=$links(['services','aircraft','about','industries','insights','coverage','how-charter-works','tools','contact','faq','privacy']);$record->update(['value'=>$value]);}
 }
}
