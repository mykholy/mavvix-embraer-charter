<?php
namespace App\Filament\Resources;
use App\Models\User;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput,Select};
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
class UserResource extends Resource{
 protected static ?string $model=User::class;
 public static function form(Schema $schema):Schema{return $schema->components([
 TextInput::make('name')->required()->maxLength(160),
 TextInput::make('email')->email()->required()->unique(ignoreRecord:true),
 TextInput::make('password')->password()->minLength(16)->maxLength(128)->required(fn(string $operation)=>$operation==='create')->dehydrated(fn($state)=>filled($state)),
 Select::make('role')->options(array_combine(['super_admin','administrator','content_manager','sales_manager','sales_agent','viewer'],['Super administrator','Administrator','Content manager','Sales manager','Sales agent','Viewer']))->required()->disabled(fn(?User $record)=>$record?->id===auth()->id())
 ]);}
 public static function table(Table $table):Table{return $table->columns([TextColumn::make('name')->searchable(),TextColumn::make('email')->searchable(),TextColumn::make('role')->badge(),TextColumn::make('created_at')->dateTime()])->recordActions([EditAction::make()]);}
 public static function getPages():array{return ['index'=>UserResource\Pages\ListRecords::route('/'),'create'=>UserResource\Pages\CreateRecord::route('/create'),'edit'=>UserResource\Pages\EditRecord::route('/{record}/edit')];}
}
