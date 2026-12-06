<?php
namespace App\Filament\Resources;
use App\Models\SiteSetting;
use App\Filament\Support\MediaPicker;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput,Textarea,FileUpload,ColorPicker,Repeater,Toggle,Select};
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Illuminate\Database\Eloquent\Builder;
class SiteSettingResource extends Resource{
 protected static ?string $model=SiteSetting::class;
 public static function form(Schema $schema):Schema{
 $is=fn($key)=>fn(?SiteSetting $record)=>$record?->key===$key;
 $routes=['quote'=>'General quote','cargo'=>'Cargo quote','private'=>'Private quote','aircraft'=>'Aircraft directory','services'=>'Services','contact'=>'Contact'];
 $menuRoutes=['home'=>'Home','services'=>'Services','aircraft'=>'Aircraft','about'=>'About','industries'=>'Industries','insights'=>'Insights','coverage'=>'International markets','how-charter-works'=>'How it works','contact'=>'Contact','faq'=>'FAQ','privacy'=>'Privacy','tools'=>'Planning tools','quote'=>'Quote'];
 $menu=fn($key,$label)=>Repeater::make('value.'.$key)->label($label)->schema([
  Select::make('route')->options($menuRoutes)->required(),
  TextInput::make('label_en')->maxLength(60),TextInput::make('label_ar')->maxLength(60),
  Toggle::make('enabled')->default(true)
 ])->reorderable()->maxItems(12)->columnSpanFull()->visible($is('chrome'));
 return $schema->components([
 TextInput::make('key')->disabled(),
 ...array_map(fn($key)=>Toggle::make('value.'.$key)->default(true)->visible($is('chrome')),['topbar','sticky_header','header_quote','floating_contact','footer_quote','planning_tools']),
 ...array_map(fn($key)=>TextInput::make('value.'.$key)->maxLength(160)->visible($is('chrome')),['topbar_en','topbar_ar','brand_subtitle_en','brand_subtitle_ar','quote_en','quote_ar','footer_title_en','footer_title_ar','contact_title_en','contact_title_ar']),
 $menu('header_links','Header navigation'),$menu('footer_links','Footer navigation'),
 ...array_map(fn($key)=>TextInput::make('value.'.$key)->url()->maxLength(500)->visible($is('chrome')),['facebook_url','instagram_url','linkedin_url']),
 Toggle::make('value.autoplay')->label('Autoplay (off by default)')->visible($is('hero')),
 TextInput::make('value.interval')->label('Slide interval in seconds')->integer()->minValue(5)->maxValue(20)->required()->visible($is('hero')),
 Repeater::make('value.slides')->label('Homepage hero slides')->schema([
  Toggle::make('enabled')->default(true),
  Toggle::make('use_home')->label('Use Home page title, summary and image')->default(false),
  TextInput::make('title_en')->label('English title')->maxLength(120),
  TextInput::make('title_ar')->label('Arabic title')->maxLength(120),
  Textarea::make('summary_en')->label('English description')->maxLength(350),
  Textarea::make('summary_ar')->label('Arabic description')->maxLength(350),
  TextInput::make('eyebrow_en')->maxLength(100),TextInput::make('eyebrow_ar')->maxLength(100),
  FileUpload::make('image')->label('Desktop image')->image()->disk('public')->directory('content')->acceptedFileTypes(['image/jpeg','image/png','image/webp','image/avif'])->maxSize(5120),
  FileUpload::make('mobile_image')->label('Mobile image (optional)')->image()->disk('public')->directory('content')->acceptedFileTypes(['image/jpeg','image/png','image/webp','image/avif'])->maxSize(5120),
  MediaPicker::make('library_image','Desktop library image'),MediaPicker::make('library_mobile_image','Mobile library image'),
  Toggle::make('illustrative')->label('Images are illustrative, not company aircraft')->default(true),
  TextInput::make('overlay')->label('Dark overlay intensity (%)')->integer()->minValue(65)->maxValue(95)->default(85),
  TextInput::make('primary_en')->maxLength(60),TextInput::make('primary_ar')->maxLength(60),
  Select::make('primary_route')->options($routes)->default('quote'),
  TextInput::make('secondary_en')->maxLength(60),TextInput::make('secondary_ar')->maxLength(60),
  Select::make('secondary_route')->options($routes)->default('aircraft')
 ])->reorderable()->cloneable()->maxItems(8)->columnSpanFull()->visible($is('hero')),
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
 public static function getEloquentQuery():Builder{return parent::getEloquentQuery()->whereIn('key',['brand','appearance','contact','navigation','hero','chrome']);}
 public static function table(Table $table):Table{return $table->columns([TextColumn::make('key')->searchable(),TextColumn::make('updated_at')->dateTime()])->recordActions([EditAction::make()]);}
 public static function getPages():array{return ['index'=>SiteSettingResource\Pages\ListRecords::route('/'),'edit'=>SiteSettingResource\Pages\EditRecord::route('/{record}/edit')];}
}
