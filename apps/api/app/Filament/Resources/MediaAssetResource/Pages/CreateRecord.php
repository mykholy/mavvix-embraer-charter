<?php
namespace App\Filament\Resources\MediaAssetResource\Pages;
use App\Filament\Resources\MediaAssetResource;
class CreateRecord extends \Filament\Resources\Pages\CreateRecord{
 protected static string $resource=MediaAssetResource::class;
 public function getTitle():string{return 'Add image';}
}
