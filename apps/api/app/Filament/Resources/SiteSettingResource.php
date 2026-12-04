<?php
namespace App\Filament\Resources;
use App\Models\SiteSetting;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput,Textarea,Select,Toggle,Repeater,FileUpload,DateTimePicker,KeyValue};
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Illuminate\Database\Eloquent\Builder;
class SiteSettingResource extends Resource {
 protected static ?string $model=SiteSetting::class;
 public static function form(Schema $schema):Schema{return $schema->components([TextInput::make('key')->disabled(),KeyValue::make('value')->columnSpanFull()]);}
 public static function table(Table $table):Table{return $table->columns([TextColumn::make('key')->searchable(),TextColumn::make('updated_at')->dateTime()])->recordActions([EditAction::make()]);}
 
 public static function getPages():array{return ['index'=>SiteSettingResource\Pages\ListRecords::route('/'),'edit'=>SiteSettingResource\Pages\EditRecord::route('/{record}/edit')];}
}
