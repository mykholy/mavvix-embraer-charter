<?php
namespace App\Filament\Resources;
use App\Models\Customer;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput,Textarea};
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
class CustomerResource extends Resource{
 protected static ?string $model=Customer::class;
 public static function form(Schema $schema):Schema{return $schema->components([
  TextInput::make('email')->disabled(),TextInput::make('name')->required()->maxLength(160),
  TextInput::make('phone')->required()->maxLength(40),TextInput::make('company')->maxLength(160),
  TextInput::make('country')->maxLength(120),TextInput::make('locale')->disabled(),
  Textarea::make('notes')->maxLength(6000)->columnSpanFull()
 ]);}
 public static function table(Table $table):Table{return $table->columns([
  TextColumn::make('name')->searchable()->sortable(),TextColumn::make('email')->searchable(),
  TextColumn::make('company')->searchable(),TextColumn::make('country'),
  TextColumn::make('inquiries_count')->counts('inquiries')->label('Inquiries')->sortable(),
  TextColumn::make('created_at')->dateTime()->sortable()
 ])->defaultSort('created_at','desc')->recordActions([EditAction::make()]);}
 public static function getRelations():array{return [CustomerResource\RelationManagers\InquiriesRelationManager::class];}
 public static function getPages():array{return ['index'=>CustomerResource\Pages\ListRecords::route('/'),'edit'=>CustomerResource\Pages\EditRecord::route('/{record}/edit')];}
}