<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\ContentEntry;
class PublishedSnapshotTest extends TestCase{
 use RefreshDatabase;
 public function test_drafts_do_not_replace_live_content_until_publish():void{
 $entry=ContentEntry::create(['kind'=>'page','slug'=>'snapshot','title'=>['en'=>'Live','ar'=>'منشور'],'summary'=>['en'=>'Public','ar'=>'عام'],'status'=>'published']);
 $entry->update(['title'=>['en'=>'Draft','ar'=>'مسودة'],'status'=>'draft']);
 $this->getJson('/api/v1/content/page/snapshot')->assertOk()->assertJsonPath('title.en','Live');
 $entry->update(['status'=>'published']);
 $this->getJson('/api/v1/content/page/snapshot')->assertJsonPath('title.en','Draft');
 $entry->update(['status'=>'unpublished']);
 $this->getJson('/api/v1/content/page/snapshot')->assertNotFound();
 }
}
