<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use App\Models\ContentEntry;
class CharterTest extends TestCase {
 use RefreshDatabase;
 public function test_published_content_only():void{
  $this->seed();
  ContentEntry::create(['kind'=>'page','slug'=>'secret','title'=>['en'=>'Draft','ar'=>'مسودة'],'summary'=>['en'=>'Draft','ar'=>'مسودة'],'status'=>'draft']);
  $this->getJson('/api/v1/content/page/home')->assertOk()->assertJsonPath('slug','home');
  $this->getJson('/api/v1/content/page/secret')->assertNotFound();
 }
 public function test_inquiry_is_validated_and_idempotent():void{
  $this->postJson('/api/v1/inquiries',[])->assertUnprocessable();
  $d=['idempotency_key'=>(string)Str::uuid(),'type'=>'general','name'=>'Test customer','email'=>'test@example.com','phone'=>'+10000000000','requirements'=>'Test fixture, not real customer data','locale'=>'en','consent'=>true];
  $first=$this->postJson('/api/v1/inquiries',$d)->assertCreated()->json('reference');
  $this->postJson('/api/v1/inquiries',$d)->assertOk()->assertJsonPath('reference',$first);
  $this->assertDatabaseCount('inquiries',1);
  $this->getJson('/api/v1/inquiries')->assertMethodNotAllowed();
 }
}
