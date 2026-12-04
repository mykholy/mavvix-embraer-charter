<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
class ProductionApiTest extends TestCase{
 use RefreshDatabase;
 public function test_internal_api_requires_token_in_production():void{
 $this->app['env']='production';
 config(['charter.internal_api_token'=>str_repeat('a',40)]);
 $this->getJson('/api/v1/site')->assertForbidden();
 $this->withHeader('X-Charter-Internal-Token',str_repeat('a',40))->getJson('/api/v1/site')->assertOk();
 }
}
