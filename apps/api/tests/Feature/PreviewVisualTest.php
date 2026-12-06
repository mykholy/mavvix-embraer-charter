<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use App\Models\{ContentEntry,SiteSetting,MediaAsset};
use Database\Seeders\PreviewVisualSeeder;
class PreviewVisualTest extends TestCase{
 use RefreshDatabase;
 public function test_page_visuals_are_seeded_and_preserve_client_changes():void{
  Storage::fake('public');$this->seed();
  $about=ContentEntry::where('kind','page')->where('slug','about')->firstOrFail();
  $contact=ContentEntry::where('kind','page')->where('slug','contact')->firstOrFail();
  $this->assertSame('content/library/mavvix-concept-aviation-hangar.webp',$about->library_image);
  $this->assertSame('content/library/mavvix-concept-business-meeting.webp',$contact->library_image);
  $about->update(['library_image'=>null,'image'=>'content/client-about.png']);
  $contact->update(['library_image'=>null]);
  $this->seed(PreviewVisualSeeder::class);
  $this->assertSame('content/client-about.png',$about->fresh()->image);
  $this->assertNull($about->fresh()->library_image);
  $this->assertNull($contact->fresh()->library_image);
  $this->assertSame(18,MediaAsset::count());
 }
}
