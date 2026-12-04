<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use App\Models\{User,Inquiry,Quotation};
class QuotationTest extends TestCase {
 use RefreshDatabase;
 public function test_total_is_computed_and_pdf_requires_authorization():void{
 $i=Inquiry::create(['reference'=>(string)Str::uuid(),'idempotency_key'=>(string)Str::uuid(),'type'=>'general','name'=>'Test fixture','email'=>'fixture@example.com','phone'=>'000','requirements'=>'Test only','locale'=>'en','consented_at'=>now()]);
 $q=Quotation::create(['inquiry_id'=>$i->id,'currency'=>'USD','items'=>[['description'=>'Test line','quantity'=>3,'unit_minor'=>125]],'valid_until'=>now()->addDay(),'status'=>'draft']);
 $this->assertEquals(375,$q->total_minor);
 $this->get(route('quotations.pdf',$q))->assertRedirect(route('filament.admin.auth.login'));
 $u=User::create(['name'=>'Viewer fixture','email'=>'viewer@example.com','password'=>'test-fixture-only-password','role'=>'viewer']);
 $this->actingAs($u)->get(route('quotations.pdf',$q))->assertForbidden();
 }
}
