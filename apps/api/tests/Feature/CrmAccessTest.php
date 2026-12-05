<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\{Inquiry,User};
use Illuminate\Support\Str;
class CrmAccessTest extends TestCase{
 use RefreshDatabase;
 private function staff(string $role,string $email):User{return User::create(['name'=>'Test fixture','email'=>$email,'password'=>'fixture-password-only','role'=>$role]);}
 private function inquiry(User $staff,string $name):Inquiry{return Inquiry::create(['reference'=>(string)Str::uuid(),'idempotency_key'=>(string)Str::uuid(),'type'=>'general','name'=>$name,'email'=>'fixture@example.com','phone'=>'+10000000000','requirements'=>'Test only','locale'=>'en','consented_at'=>now(),'assigned_to'=>$staff->id,'follow_up_at'=>now()->subHour()]);}
 public function test_agent_export_is_scoped_and_formula_safe():void{
  $a=$this->staff('sales_agent','agent-a@example.com');$b=$this->staff('sales_agent','agent-b@example.com');$v=$this->staff('viewer','viewer@example.com');
  $one=$this->inquiry($a,'=1+1');$two=$this->inquiry($b,'Other fixture');
  $this->actingAs($a);
  $this->assertEquals(1,Inquiry::query()->visibleTo($a)->dueForFollowUp()->count());
  $csv=$this->get(route('inquiries.export'))->assertOk()->streamedContent();
  $this->assertStringContainsString($one->reference,$csv);
  $this->assertStringNotContainsString($two->reference,$csv);
  $this->assertStringContainsString("'=1+1",$csv);
  $this->actingAs($v)->get(route('inquiries.export'))->assertForbidden();
 }
 public function test_followup_changes_are_recorded():void{
  $a=$this->staff('sales_agent','agent@example.com');$i=$this->inquiry($a,'Fixture');
  $this->actingAs($a);$i->update(['status'=>'contacted','priority'=>'high','follow_up_at'=>now()->addDay()]);
  $this->assertEquals(3,$i->activities()->count());
  $this->assertDatabaseHas('inquiry_activities',['inquiry_id'=>$i->id,'event'=>'priority_changed','user_id'=>$a->id]);
  $this->assertEquals(0,Inquiry::query()->visibleTo($a)->dueForFollowUp()->count());
 }
}
