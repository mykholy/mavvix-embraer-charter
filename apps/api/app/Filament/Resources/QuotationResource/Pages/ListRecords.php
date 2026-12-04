<?php
namespace App\Filament\Resources\QuotationResource\Pages;
use App\Filament\Resources\QuotationResource;
class ListRecords extends \Filament\Resources\Pages\ListRecords {protected static string $resource=QuotationResource::class;protected function getHeaderActions():array{return [\Filament\Actions\CreateAction::make()];}}
