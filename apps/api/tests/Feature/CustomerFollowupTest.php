<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{DB,Gate};
use Illuminate\Support\Str;
use App\Models\{Inquiry,Customer,User};
use App\Services\FollowupReminderService;
class CustomerFollowupTest extends TestCase{
 use RefreshDatabase;
 private function staff(string $role):User{return User::create(['name'=>'Fixture','email'=>$role.'@example.com','password'=>'fixture-password-only','role'=>$role]);}
 private function inquiry(User $staff,string $email='customer@example.com'):Inquiry{return Inquiry::create(['reference'=>(string)Str::uuid(),'idempotency_key'=>(string)Str::uuid(),'type'=>'general','name'=>'Customer fixture','email'=>$email,'phone'=>'000','requirements'=>'Fixture only','locale'=>'en','consented_at'=>now(),'assigned_to'=>$staff->id,'follow_up_at'=>now()->subHour()]);}
 public function test_customer_is_deduplicated_and_manager_only():void{
  $agent=$this->staff('sales_agent');$manager=$this->staff('sales_manager');
  $one=$this->inquiry($agent);$two=$this->inquiry($manager,'CUSTOMER@example.com');
  $this->assertSame($one->customer_id,$two->customer_id);
  $this->assertSame(1,Customer::count());
  $this->assertSame(2,$one->customer->inquiries()->count());
  $this->assertFalse(Gate::forUser($agent)->allows('view',$one->customer));
  $this->assertTrue(Gate::forUser($manager)->allows('view',$one->customer));
  $this->actingAs($manager)->get('/admin/customers')->assertOk();
 }
 public function test_due_notifications_are_deduplicated_and_scoped():void{
  $agent=$this->staff('sales_agent');$other=$this->staff('sales_manager');
  $one=$this->inquiry($agent);$closed=$this->inquiry($other,'closed@example.com');$closed->update(['status'=>'closed_won']);
  $service=app(FollowupReminderService::class);
  $this->assertSame(1,$service->sendDue());$this->assertSame(0,$service->sendDue());
  $this->assertSame(1,$agent->notifications()->count());$this->assertSame(0,$other->notifications()->count());
  $this->assertSame(1,DB::table('followup_receipts')->count());
  $this->assertStringNotContainsString($one->email,json_encode($agent->notifications()->first()->data));
  $one->update(['assigned_to'=>$other->id]);$this->assertSame(1,$service->sendDue());
  $this->assertSame(1,$other->notifications()->count());
 }
 public function test_pdf_returns_actual_pdf_to_manager():void{
  $manager=$this->staff('sales_manager');$i=$this->inquiry($manager);
  $q=\App\Models\Quotation::create(['inquiry_id'=>$i->id,'currency'=>'USD','items'=>[['description'=>'Fixture','quantity'=>2,'unit_minor'=>100]],'valid_until'=>now()->addDay(),'status'=>'draft']);
  $response=$this->actingAs($manager)->get(route('quotations.pdf',$q))->assertOk()->assertHeader('Content-Type','application/pdf');
  $this->assertStringStartsWith('%PDF-',$response->getContent());
 }
}