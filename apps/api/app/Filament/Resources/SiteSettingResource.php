<?php
namespace App\Filament\Resources;
use App\Models\SiteSetting;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput,Textarea,FileUpload,ColorPicker};
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
class SiteSettingResource extends Resource{
 protected static ?string $model=SiteSetting::class;
 public static function form(Schema $schema):Schema{
 $is=fn($key)=>fn(?SiteSetting $record)=>$record?->key===$key;
 return $schema->components([
 TextInput::make('key')->disabled(),
 TextInput::make('value.name')->label('Company name')->required()->maxLength(100)->visible($is('brand')),
 TextInput::make('value.tagline_en')->label('English tagline')->maxLength(250)->visible($is('brand')),
 TextInput::make('value.tagline_ar')->label('Arabic tagline')->maxLength(250)->visible($is('brand')),
 FileUpload::make('value.logo')->label('Header logo')->disk('public')->directory('content')->image()->acceptedFileTypes(['image/png','image/jpeg','image/webp'])->maxSize(2048)->visible($is('brand'))->formatStateUsing(fn($state)=>is_string($state)&&str_starts_with($state,'/brand/')?null:$state),
 FileUpload::make('value.footer_logo')->label('Footer logo')->disk('public')->directory('content')->image()->acceptedFileTypes(['image/png','image/jpeg','image/webp'])->maxSize(2048)->visible($is('brand')),
 FileUpload::make('value.favicon')->label('Favicon PNG')->disk('public')->directory('content')->image()->acceptedFileTypes(['image/png'])->maxSize(1024)->visible($is('brand')),
 TextInput::make('value.email')->email()->visible($is('contact')),
 TextInput::make('value.phone')->tel()->regex('/^\+[0-9]{7,15}$/')->visible($is('contact')),
 TextInput::make('value.whatsapp')->regex('/^\+[0-9]{7,15}$/')->visible($is('contact')),
 Textarea::make('value.address_en')->visible($is('contact')),
 Textarea::make('value.address_ar')->visible($is('contact')),
 ...array_map(fn($key)=>ColorPicker::make('value.'.$key)->required()->visible($is('appearance')),['primary','secondary','accent','gold','background','text']),
 ...array_map(fn($key)=>TextInput::make('value.'.$key)->maxLength(80)->visible($is('navigation')),['home','home_ar','services','services_ar','aircraft','aircraft_ar','about','about_ar','insights','insights_ar','contact','contact_ar'])
 ]);
 }
 public static function table(Table $table):Table{return $table->columns([TextColumn::make('key')->searchable(),TextColumn::make('updated_at')->dateTime()])->recordActions([EditAction::make()]);}
 public static function getPages():array{return ['index'=>SiteSettingResource\Pages\ListRecords::route('/'),'edit'=>SiteSettingResource\Pages\EditRecord::route('/{record}/edit')];}
}
