<?php
namespace App\Filament\Resources;
use App\Models\ContentEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput,Textarea,Select,Toggle,Repeater,FileUpload,DateTimePicker,KeyValue,RichEditor};
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Illuminate\Database\Eloquent\Builder;
class ContentEntryResource extends Resource {
 protected static ?string $model=ContentEntry::class;
 public static function form(Schema $schema):Schema{return $schema->components([Select::make('kind')->disabled(fn(?ContentEntry $record)=>$record?->published_at!==null)->options(array_combine(['page','service','aircraft','industry','region','article','faq'],['Page','Service','Aircraft','Industry','Region','Article','FAQ']))->required(),TextInput::make('slug')->required()->disabled(fn(?ContentEntry $record)=>$record?->published_at!==null)->maxLength(140)->regex('/^[a-z0-9-]+$/'),TextInput::make('title.en')->required(),TextInput::make('title.ar')->required(),Textarea::make('summary.en')->required(),Textarea::make('summary.ar')->required(),FileUpload::make('image')->image()->disk('public')->directory('content')->maxSize(5120)->acceptedFileTypes(['image/jpeg','image/png','image/webp','image/avif']),Repeater::make('sections')->schema([Select::make('type')->options(['text'=>'Text','cta'=>'Call to action','editorial'=>'Editorial','services'=>'Services directory','aircraft'=>'Aircraft directory','industries'=>'Industries','articles'=>'Article listing','faq'=>'FAQ','process'=>'Inquiry process','coverage'=>'International markets','responsibility'=>'Operational responsibility'])->required(),TextInput::make('title.en'),TextInput::make('title.ar'),Textarea::make('body.en'),Textarea::make('body.ar'),FileUpload::make('image')->image()->disk('public')->directory('content')->maxSize(5120)->acceptedFileTypes(['image/jpeg','image/png','image/webp','image/avif']),Select::make('theme')->options(['light'=>'Light','soft'=>'Soft','dark'=>'Dark'])->default('light'),Toggle::make('enabled')->default(true),Select::make('width')->options(['narrow'=>'Narrow','wide'=>'Wide'])->default('narrow'),Select::make('visibility')->options(['all'=>'All devices','desktop'=>'Desktop','mobile'=>'Mobile'])->default('all')])->reorderable()->cloneable()->columnSpanFull(),TextInput::make('seo.en.title'),TextInput::make('seo.ar.title'),Textarea::make('seo.en.description'),Textarea::make('seo.ar.description'),Select::make('status')->options(['draft'=>'Save draft (keep last published version)','published'=>'Publish changes','unpublished'=>'Unpublish'])->required(),Toggle::make('featured'),TextInput::make('sort_order')->numeric()->default(0)]);}
 public static function table(Table $table):Table{return $table->columns([TextColumn::make('title.en')->searchable(),TextColumn::make('kind')->badge(),TextColumn::make('slug'),TextColumn::make('status')->badge(),TextColumn::make('updated_at')->dateTime()->sortable()])->recordActions([EditAction::make()]);}
 
 public static function getPages():array{return ['index'=>ContentEntryResource\Pages\ListRecords::route('/'),'create'=>ContentEntryResource\Pages\CreateRecord::route('/create'),'edit'=>ContentEntryResource\Pages\EditRecord::route('/{record}/edit')];}
}
