<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\ContentEntry;
use Database\Seeders\PremiumEditorialSeeder;
class PremiumEditorialTest extends TestCase{
 use RefreshDatabase;
 public function test_all_article_and_industry_defaults_are_expanded_and_custom_edits_preserved():void{
  $this->seed();
  foreach(ContentEntry::whereIn('kind',['article','industry'])->get() as $entry){
   $this->assertGreaterThanOrEqual(3,count($entry->sections));
   foreach($entry->sections as $section){$this->assertNotEmpty($section['body']['en']);$this->assertNotEmpty($section['body']['ar']);}
  }
  $entry=ContentEntry::where('slug','commercial-inquiry')->firstOrFail();
  $sections=$entry->sections;$sections[0]['body']['en']='Custom editorial text';
  $entry->update(['sections'=>$sections]);
  $this->seed(PremiumEditorialSeeder::class);
  $this->assertSame($sections,$entry->fresh()->sections);
  $this->assertCount(4,ContentEntry::where('slug','executive-travel')->firstOrFail()->sections);
 }
}
