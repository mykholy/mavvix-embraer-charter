<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\SiteSetting;
use Database\Seeders\HeroSeeder;
class HeroSettingsTest extends TestCase{
 use RefreshDatabase;
 public function test_hero_settings_are_seeded_and_not_overwritten():void{
  $this->seed();
  $this->getJson('/api/v1/site')->assertOk()->assertJsonPath('hero.autoplay',false)->assertJsonCount(2,'hero.slides');
  $record=SiteSetting::where('key','hero')->firstOrFail();
  $value=$record->value;$value['slides'][1]['enabled']=false;
  $record->update(['value'=>$value]);
  $this->seed(HeroSeeder::class);
  $this->getJson('/api/v1/site')->assertJsonPath('hero.slides.1.enabled',false);
 }
}
