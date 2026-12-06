<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{Storage,File};
use App\Models\{ContentEntry,MediaAsset};
use Database\Seeders\AdditionalVisualSeeder;
class AdditionalVisualImportTest extends TestCase{
 use RefreshDatabase;
 private function withPack(array $rows,callable $callback):void{
  $root=sys_get_temp_dir().'/charter-media-'.bin2hex(random_bytes(12));
  File::makeDirectory($root.'/assets',0750,true);
  $previous=getenv('CHARTER_MEDIA_IMPORT_DIR');
  try{
   $manifest=[];
   foreach($rows as [$file,$data,$hash,$targets]){
    File::put($root.'/assets/'.$file,$data);
    $manifest[]=['file'=>$file,'name'=>'Test illustration','ar'=>'صورة اختبار','sha256'=>$hash,'targets'=>$targets];
   }
   File::put($root.'/manifest.json',json_encode($manifest,JSON_THROW_ON_ERROR));
   putenv('CHARTER_MEDIA_IMPORT_DIR='.$root);$callback();
  }finally{
   putenv($previous===false?'CHARTER_MEDIA_IMPORT_DIR':'CHARTER_MEDIA_IMPORT_DIR='.$previous);
   File::deleteDirectory($root);
  }
 }
 private function entry(string $slug,?string $image=null):ContentEntry{
  return ContentEntry::create(['kind'=>'article','slug'=>$slug,'title'=>['en'=>'Fixture','ar'=>'اختبار'],'summary'=>['en'=>'Fixture','ar'=>'اختبار'],'status'=>'published','image'=>$image]);
 }
 public function test_import_assigns_only_empty_fields_and_restores_missing_files():void{
  Storage::fake('public');$a=$this->entry('fixture-empty');$b=$this->entry('fixture-custom','content/existing.png');
  $data=base64_decode('UklGRhwAAABXRUJQVlA4TA8AAAAvB8ABAAcQUcD+ByKi/wEA');
  $file='mavvix-concept-fixture.webp';$path='content/library/'.$file;
  $this->withPack([[$file,$data,hash('sha256',$data),[['article','fixture-empty'],['article','fixture-custom']]]],function()use($a,$b,$path){
   $this->seed(AdditionalVisualSeeder::class);
   $this->assertSame(1,MediaAsset::count());
   $this->assertSame($path,$a->fresh()->library_image);
   $this->assertNull($b->fresh()->library_image);
   $this->assertSame('content/existing.png',$b->fresh()->image);
   $a->update(['library_image'=>null]);
   Storage::disk('public')->delete($path);
   $this->seed(AdditionalVisualSeeder::class);
   Storage::disk('public')->assertExists($path);
   $this->assertSame(1,MediaAsset::count());
   $this->assertNull($a->fresh()->library_image);
  });
 }
 public function test_invalid_checksum_prevents_all_import_mutation():void{
  Storage::fake('public');
  $a=base64_decode('UklGRhwAAABXRUJQVlA4TA8AAAAvB8ABAAcQUcD+ByKi/wEA');
  $b=base64_decode('UklGRhwAAABXRUJQVlA4TBAAAAAvB8ABAAfQ6/5H/wMR0f8A');
  $this->withPack([['mavvix-concept-first.webp',$a,hash('sha256',$a),[]],['mavvix-concept-second.webp',$b,str_repeat('0',64),[]]],function(){
   try{$this->seed(AdditionalVisualSeeder::class);$this->fail('Expected checksum failure');}
   catch(\RuntimeException $e){$this->assertStringContainsString('Checksum mismatch',$e->getMessage());}
   $this->assertSame(0,MediaAsset::count());
   $this->assertSame([],Storage::disk('public')->allFiles());
  });
 }
}
