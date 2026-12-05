<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\ContentEntry;
use Database\Seeders\DetailContentSeeder;
class DetailContentTest extends TestCase{
 use RefreshDatabase;
 public function test_detail_sections_are_seeded_and_preserve_edits():void{
  $this->seed();
  $entry=ContentEntry::where('kind','service')->where('slug','private-jet')->firstOrFail();
  $this->assertCount(4,$entry->sections);
  $sections=$entry->sections;$sections[0]['title']['en']='Custom title';
  $entry->update(['sections'=>$sections]);
  $this->seed(DetailContentSeeder::class);
  $this->getJson('/api/v1/content/service/private-jet')->assertOk()->assertJsonPath('sections.0.title.en','Custom title');
 }
 public function test_public_directory_sorts_published_snapshots_not_drafts():void{
  foreach([['second',20],['first',10]] as [$slug,$sort])ContentEntry::create(['kind'=>'service','slug'=>$slug,'title'=>['en'=>$slug,'ar'=>$slug],'summary'=>['en'=>'Text','ar'=>'نص'],'status'=>'published','sort_order'=>$sort]);
  ContentEntry::where('slug','second')->firstOrFail()->update(['sort_order'=>0,'status'=>'draft']);
  $this->getJson('/api/v1/content/service')->assertOk()->assertJsonPath('data.0.slug','first')->assertJsonPath('data.1.slug','second');
 }
}
