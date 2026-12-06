<?php
namespace App\Filament\Resources\CustomerResource\RelationManagers;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Resources\InquiryResource;
use App\Models\Inquiry;
class InquiriesRelationManager extends RelationManager{
 protected static string $relationship='inquiries';
 public function table(Table $table):Table{return $table->columns([
 TextColumn::make('reference')->url(fn(Inquiry $record)=>InquiryResource::getUrl('edit',['record'=>$record])),
 TextColumn::make('type')->badge(),TextColumn::make('status')->badge(),TextColumn::make('created_at')->dateTime()
 ])->defaultSort('created_at','desc');}
}