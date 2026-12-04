<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\ContentEntry;
use Database\Seeders\HomepageSeeder;
class HomepageLayoutTest extends TestCase {
 use RefreshDatabase;
 public function test_homepage_sections_are_editable_and_seed_is_non_destructive():void {
  $this->seed();
  $home=ContentEntry::where('kind','page')->where('slug','home')->firstOrFail();
  $this->assertCount(11,$home->sections);
  $this->assertEquals('quick',$home->sections[0]['type']);
  $sections=$home->sections;$sections[0]['enabled']=false;
  $home->update(['sections'=>$sections]);
  $this->seed(HomepageSeeder::class);
  $this->assertFalse($home->fresh()->sections[0]['enabled']);
  $this->getJson('/api/v1/content/page/home')->assertOk()->assertJsonPath('sections.0.enabled',false);
 }
}
