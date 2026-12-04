<?php
namespace App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource;
class ListRecords extends \Filament\Resources\Pages\ListRecords{protected static string $resource=UserResource::class;protected function getHeaderActions():array{return [\Filament\Actions\CreateAction::make()];}}
