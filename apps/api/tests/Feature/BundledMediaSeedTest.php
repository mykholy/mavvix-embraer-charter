<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use App\Models\{ContentEntry,MediaAsset,User,Inquiry};
class BundledMediaSeedTest extends TestCase{
 use RefreshDatabase;
 public function test_default_database_seed_imports_all_bundled_assets_and_preserves_existing_content():void{
  Storage::fake('public');
  $this->seed();
  $this->assertSame(18,MediaAsset::count());
  $this->assertSame(16,MediaAsset::where('collection','Additional aviation concepts')->count());
  $manifest=json_decode(file_get_contents(database_path('seeders/data/media/manifest.json')),true,512,JSON_THROW_ON_ERROR);
  $this->assertCount(16,$manifest);
  foreach($manifest as $row){
   $path='content/library/'.$row['file'];
   Storage::disk('public')->assertExists($path);
   $this->assertSame($row['sha256'],hash('sha256',Storage::disk('public')->get($path)));
   $this->assertDatabaseHas('media_assets',['path'=>$path,'sha256'=>$row['sha256']]);
   foreach($row['targets'] as [$kind,$slug]){
    $entry=ContentEntry::where('kind',$kind)->where('slug',$slug)->firstOrFail();
    $this->assertSame($path,$entry->library_image);
   }
  }
  $this->assertSame(12,ContentEntry::where('kind','article')->whereNotNull('library_image')->count());
  $this->assertSame(8,ContentEntry::where('kind','industry')->whereNotNull('library_image')->count());
  $this->assertSame(6,ContentEntry::where('kind','service')->whereNotNull('library_image')->count());
  $this->assertSame(0,User::count());$this->assertSame(0,Inquiry::count());
  $entry=ContentEntry::where('kind','article')->where('slug','commercial-inquiry')->firstOrFail();
  $path=$entry->library_image;
  $entry->update(['title'=>['en'=>'Customized article','ar'=>'مقال مخصص'],'library_image'=>null,'image'=>'content/client.png']);
  Storage::disk('public')->delete($path);
  Storage::disk('public')->delete('content/library/mavvix-cargo-hero.avif');
  $this->seed();
  $this->assertSame(18,MediaAsset::count());
  $this->assertSame('Customized article',$entry->fresh()->title['en']);
  $this->assertSame('content/client.png',$entry->fresh()->image);
  $this->assertNull($entry->fresh()->library_image);
  Storage::disk('public')->assertExists($path);
  Storage::disk('public')->assertExists('content/library/mavvix-cargo-hero.avif');
 }
 public function test_previously_seeded_database_gets_new_article_default_without_resetting_old_choices():void{
  Storage::fake('public');$this->seed();
  $article=ContentEntry::where('kind','article')->where('slug','private-aviation-inquiries')->firstOrFail();
  $service=ContentEntry::where('kind','service')->where('slug','private-jet')->firstOrFail();
  $article->update(['library_image'=>null]);$service->update(['library_image'=>null,'image'=>'content/client-service.png']);
  \App\Models\SiteSetting::where('key','visual_defaults_article_v1')->delete();
  $this->seed();
  $this->assertSame('content/library/mavvix-private-jet.avif',$article->fresh()->library_image);
  $this->assertSame('content/client-service.png',$service->fresh()->image);
  $this->assertNull($service->fresh()->library_image);
  $article->refresh()->update(['library_image'=>null]);
  $this->assertNull($article->fresh()->library_image);
  $this->seed();
  $this->assertNull($article->fresh()->library_image);
 }
}
