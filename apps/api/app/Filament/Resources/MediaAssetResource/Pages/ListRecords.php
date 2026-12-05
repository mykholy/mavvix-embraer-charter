<?php
namespace App\Filament\Resources\MediaAssetResource\Pages;
use App\Filament\Resources\MediaAssetResource;
class ListRecords extends \Filament\Resources\Pages\ListRecords{
 protected static string $resource=MediaAssetResource::class;
 public function getTitle():string{return 'Media Library';}
 protected function getHeaderActions():array{return [\Filament\Actions\CreateAction::make()->label('Add image')];}
}
