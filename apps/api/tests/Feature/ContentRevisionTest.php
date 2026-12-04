<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\{ContentEntry,User};
class ContentRevisionTest extends TestCase{
 use RefreshDatabase;
 public function test_revision_restores_as_draft():void{
 $user=User::create(['name'=>'Test admin','email'=>'content-fixture@example.com','password'=>'only-test-fixture','role'=>'super_admin']);
 $this->actingAs($user);
 $entry=ContentEntry::create(['kind'=>'page','slug'=>'revision-test','title'=>['en'=>'Before','ar'=>'قبل'],'summary'=>['en'=>'Text','ar'=>'نص'],'status'=>'published']);
 $entry->update(['title'=>['en'=>'After','ar'=>'بعد']]);
 $this->assertDatabaseCount('content_revisions',1);
 $entry->revisions()->firstOrFail()->restoreDraft();
 $this->assertEquals('Before',$entry->fresh()->title['en']);
 $this->assertEquals('draft',$entry->fresh()->status);
 $this->getJson('/api/v1/content/page/revision-test')->assertJsonPath('title.en','After');
 }
}
