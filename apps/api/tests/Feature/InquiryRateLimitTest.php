<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
class InquiryRateLimitTest extends TestCase{
 use RefreshDatabase;
 public function test_default_accepts_more_than_five_requests_without_rate_limiting_reads():void{
  $this->assertSame(120,config('charter.inquiry_limit_minute'));
  $this->assertSame(1200,config('charter.inquiry_limit_hour'));
  for($i=0;$i<8;$i++)$this->postJson('/api/v1/inquiries',[])->assertUnprocessable();
  for($i=0;$i<10;$i++)$this->getJson('/api/v1/site')->assertOk();
 }
 public function test_configured_minute_and_hour_limits_are_enforced():void{
  config(['charter.inquiry_limit_minute'=>2,'charter.inquiry_limit_hour'=>3]);
  $this->postJson('/api/v1/inquiries',[])->assertUnprocessable();
  $this->postJson('/api/v1/inquiries',[])->assertUnprocessable();
  $this->postJson('/api/v1/inquiries',[])->assertStatus(429)->assertHeader('Retry-After');
  $this->travel(61)->seconds();
  $this->postJson('/api/v1/inquiries',[])->assertUnprocessable();
  $this->postJson('/api/v1/inquiries',[])->assertStatus(429)->assertHeader('Retry-After');
  $this->getJson('/api/v1/site')->assertOk();
 }
}
