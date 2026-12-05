<?php
namespace App\Filament\Resources\InquiryResource\RelationManagers;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
class ActivitiesRelationManager extends RelationManager{
 protected static string $relationship='activities';
 public function table(Table $table):Table{return $table->columns([
 TextColumn::make('event')->badge(),TextColumn::make('details.from')->label('Previous')->formatStateUsing(fn($state)=>(string)$state)->placeholder('—'),TextColumn::make('details.to')->label('Updated')->formatStateUsing(fn($state)=>(string)$state)->placeholder('—'),TextColumn::make('created_at')->dateTime()->sortable()
 ])->defaultSort('created_at','desc');}
}
