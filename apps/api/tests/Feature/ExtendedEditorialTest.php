<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\ContentEntry;
use Database\Seeders\ExtendedEditorialSeeder;
class ExtendedEditorialTest extends TestCase{
 use RefreshDatabase;
 public function test_editorial_inventory_and_non_destructive_seed():void{
  $this->seed();
  $this->assertEquals(12,ContentEntry::where('kind','article')->count());
  $this->assertEquals(20,ContentEntry::where('kind','faq')->count());
  $this->assertEquals(6,ContentEntry::where('kind','region')->count());
  $entry=ContentEntry::where('slug','commercial-inquiry')->firstOrFail();
  $entry->update(['title'=>['en'=>'Edited','ar'=>'معدل']]);
  $this->seed(ExtendedEditorialSeeder::class);
  $this->assertEquals('Edited',$entry->fresh()->title['en']);
  $this->assertEquals(12,ContentEntry::where('kind','article')->count());
 }
}
