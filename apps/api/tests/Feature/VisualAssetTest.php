<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use App\Models\{MediaAsset,ContentEntry,SiteSetting};
use Database\Seeders\{VisualAssetSeeder,ChromeSeeder};
class VisualAssetTest extends TestCase{
 use RefreshDatabase;
 public function test_bundled_media_and_non_destructive_assignment():void{
  Storage::fake('public');$this->seed();
  $this->assertSame(2,MediaAsset::where('collection','Aviation concepts')->count());
  $asset=MediaAsset::where('path','content/library/mavvix-private-jet.avif')->firstOrFail();
  $this->assertSame('14bee0928cba73f0a9bf33b1d64b805359c93ac6e760343fde09841aeddc79dd',$asset->sha256);
  $entry=ContentEntry::where('slug','private-jet')->firstOrFail();
  $this->assertSame($asset->path,$entry->library_image);
  $entry->update(['library_image'=>null]);
  $this->seed(VisualAssetSeeder::class);
  $this->assertNull($entry->fresh()->library_image);
  $this->assertSame(2,MediaAsset::where('collection','Aviation concepts')->count());
 }
 public function test_chrome_configuration_is_public_and_preserves_edits():void{
  Storage::fake('public');$this->seed();
  $record=SiteSetting::where('key','chrome')->firstOrFail();$value=$record->value;$value['topbar']=false;$value['header_links'][0]['label_en']='Start';$record->update(['value'=>$value]);
  $this->seed(ChromeSeeder::class);
  $this->getJson('/api/v1/site')->assertOk()->assertJsonPath('chrome.topbar',false)->assertJsonPath('chrome.header_links.0.label_en','Start')->assertJsonMissingPath('settings.visual_defaults_v1');
 }
}
