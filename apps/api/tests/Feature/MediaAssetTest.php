<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{Storage,Gate};
use Illuminate\Validation\ValidationException;
use App\Models\{MediaAsset,ContentEntry,User};
class MediaAssetTest extends TestCase{
 use RefreshDatabase;
 private function asset(string $name='first'):MediaAsset{
  $path='content/library/'.$name.'.png';
  Storage::disk('public')->put($path,base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jR1sAAAAASUVORK5CYII='));
  return MediaAsset::create(['path'=>$path,'name'=>$name,'source'=>'Automated test fixture']);
 }
 public function test_image_metadata_and_duplicate_detection():void{
  Storage::fake('public');$a=$this->asset();
  $this->assertEquals('image/png',$a->mime);$this->assertEquals(1,$a->width);$this->assertEquals(64,strlen($a->sha256));
  $this->expectException(ValidationException::class);$this->asset('duplicate');
 }
 public function test_asset_cannot_be_deleted_and_published_reference_stays_live():void{
  Storage::fake('public');$a=$this->asset();
  $entry=ContentEntry::create(['kind'=>'page','slug'=>'media-test','title'=>['en'=>'Media','ar'=>'وسائط'],'summary'=>['en'=>'Text','ar'=>'نص'],'library_image'=>$a->path,'status'=>'published']);
  $entry->update(['library_image'=>null,'status'=>'draft']);
  $this->getJson('/api/v1/content/page/media-test')->assertOk()->assertJsonPath('library_image',$a->path);
  $this->expectException(ValidationException::class);$a->delete();
 }
 public function test_media_access_is_role_scoped():void{
  $agent=User::create(['name'=>'Test','email'=>'media-agent@example.com','password'=>'fixture-password-only','role'=>'sales_agent']);
  $manager=User::create(['name'=>'Test','email'=>'media-manager@example.com','password'=>'fixture-password-only','role'=>'content_manager']);
  $this->assertFalse(Gate::forUser($agent)->allows('viewAny',MediaAsset::class));
  $this->assertTrue(Gate::forUser($manager)->allows('create',MediaAsset::class));
 }
 public function test_admin_media_pages_render():void{
  $admin=User::create(['name'=>'Admin fixture','email'=>'media-admin@example.com','password'=>'fixture-password-only','role'=>'super_admin']);
  $this->actingAs($admin)->get('/admin/media-assets')->assertOk()->assertSee('Media Library');
  $this->get('/admin/media-assets/create')->assertOk()->assertSee('Public marketing image');
 }
 #[\PHPUnit\Framework\Attributes\DataProvider('mediaRoleCases')]
 public function test_media_route_permissions(string $role,string $path,int $status):void{
  $staff=User::create(['name'=>'Role fixture','email'=>'media-role@example.com','password'=>'fixture-password-only','role'=>$role]);
  $this->actingAs($staff)->get($path)->assertStatus($status);
 }
 public static function mediaRoleCases():array{return [
  'content manager can create'=>['content_manager','/admin/media-assets/create',200],
  'viewer can list'=>['viewer','/admin/media-assets',200],
  'viewer cannot create'=>['viewer','/admin/media-assets/create',403],
  'sales agent cannot list'=>['sales_agent','/admin/media-assets',403],
  'sales agent cannot create'=>['sales_agent','/admin/media-assets/create',403]
 ];}
}
