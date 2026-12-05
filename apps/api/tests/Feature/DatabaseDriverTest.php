<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use App\Models\ContentEntry;
class DatabaseDriverTest extends TestCase{
 use RefreshDatabase;
 public function test_database_driver_and_bilingual_json_query():void{
  $expected=getenv('CI_EXPECT_DB_DRIVER');
  $driver=DB::connection()->getDriverName();
  if($expected!==false&&$expected!=='')$this->assertSame($expected,$driver);
  else $this->assertContains($driver,['sqlite','mysql','mariadb']);
  $this->seed();
  $this->assertSame(12,ContentEntry::where('kind','article')->count());
  $this->assertSame(20,ContentEntry::where('kind','faq')->count());
  $this->getJson('/api/v1/content/article?q='.urlencode('إعداد استفسار تأجير تجاري'))->assertOk()->assertJsonPath('data.0.slug','commercial-inquiry');
 }
}
