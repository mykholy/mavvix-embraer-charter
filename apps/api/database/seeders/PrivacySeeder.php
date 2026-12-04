<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\ContentEntry;
class PrivacySeeder extends Seeder {
 public function run():void {
  ContentEntry::firstOrCreate(['kind'=>'page','slug'=>'privacy'],[
   'title'=>['en'=>'Inquiry privacy information','ar'=>'معلومات خصوصية الاستفسار'],
   'summary'=>['en'=>'The inquiry form collects contact details and charter requirements to enable a response. This is an interim information notice, not an approved final privacy policy.','ar'=>'يجمع نموذج الاستفسار بيانات التواصل ومتطلبات التأجير لإتاحة الرد على الطلب. هذا إشعار معلومات مؤقت وليس سياسة خصوصية نهائية معتمدة.'],
   'status'=>'published',
   'sections'=>[
    ['type'=>'text','title'=>['en'=>'Information you provide','ar'=>'المعلومات التي تقدمها'],'body'=>['en'=>'Do not include identity documents, financial credentials or sensitive information in the inquiry form.','ar'=>'لا تدرج مستندات الهوية أو بيانات الاعتماد المالية أو المعلومات الحساسة في نموذج الاستفسار.']]
   ]
  ]);
 }
}
