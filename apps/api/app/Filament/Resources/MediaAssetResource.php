<?php
namespace App\Filament\Resources;
use App\Models\MediaAsset;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput,Textarea,FileUpload};
use Filament\Tables\Columns\{ImageColumn,TextColumn};
use Filament\Actions\EditAction;
class MediaAssetResource extends Resource{
 protected static ?string $model=MediaAsset::class;
 protected static ?string $slug='media-assets';
 protected static ?string $modelLabel='Media asset';
 protected static ?string $pluralModelLabel='Media Library';
 public static function form(Schema $schema):Schema{return $schema->components([
  FileUpload::make('path')->label('Public marketing image')->disk('public')->directory('content/library')->image()->acceptedFileTypes(['image/jpeg','image/png','image/webp','image/avif'])->maxSize(5120)->required()->disabled(fn(?MediaAsset $record)=>$record!==null),
  TextInput::make('name')->required()->maxLength(160),
  TextInput::make('collection')->maxLength(80),
  TextInput::make('alt.en')->label('English alternative text')->maxLength(250),
  TextInput::make('alt.ar')->label('Arabic alternative text')->maxLength(250),
  Textarea::make('caption.en')->maxLength(500),Textarea::make('caption.ar')->maxLength(500),
  TextInput::make('source')->label('Source / license / provenance')->maxLength(250)->required()
 ]);}
 public static function table(Table $table):Table{return $table->columns([
  ImageColumn::make('path')->disk('public')->label('Preview'),
  TextColumn::make('name')->searchable()->sortable(),TextColumn::make('collection')->searchable(),
  TextColumn::make('mime')->badge(),TextColumn::make('width'),TextColumn::make('height'),
  TextColumn::make('bytes')->label('Size (KB)')->formatStateUsing(fn($state)=>number_format($state/1024,1))->sortable(),
  TextColumn::make('created_at')->dateTime()->sortable()
 ])->defaultSort('created_at','desc')->recordActions([EditAction::make()]);}
 public static function getPages():array{return ['index'=>MediaAssetResource\Pages\ListRecords::route('/'),'create'=>MediaAssetResource\Pages\CreateRecord::route('/create'),'edit'=>MediaAssetResource\Pages\EditRecord::route('/{record}/edit')];}
}
