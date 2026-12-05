<?php
namespace App\Filament\Resources\InquiryResource\Pages;
use App\Filament\Resources\InquiryResource;
use Filament\Actions\Action;
class ListRecords extends \Filament\Resources\Pages\ListRecords{
 protected static string $resource=InquiryResource::class;
 protected function getHeaderActions():array{return [Action::make('export')->label('Export permitted inquiries (CSV)')->url(fn()=>route('inquiries.export'))];}
}
