<?php
namespace App\Filament\Resources\ContentEntryResource\Pages;
use App\Filament\Resources\ContentEntryResource;
class ListRecords extends \Filament\Resources\Pages\ListRecords {protected static string $resource=ContentEntryResource::class;protected function getHeaderActions():array{return [\Filament\Actions\CreateAction::make()];}}
