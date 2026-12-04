<?php
namespace App\Filament\Resources;
use App\Models\Quotation;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Forms\Components\{Select,Repeater,TextInput,Textarea,DatePicker};
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\{EditAction,Action};
class QuotationResource extends Resource {
 protected static ?string $model=Quotation::class;
 public static function form(Schema $schema):Schema{return $schema->components([
 Select::make('inquiry_id')->relationship('inquiry','reference')->searchable()->required(),
 Select::make('currency')->options(array_combine(['USD','EUR','GBP','EGP','AED','SAR'],['USD','EUR','GBP','EGP','AED','SAR']))->required(),
 Repeater::make('items')->schema([TextInput::make('description')->required()->maxLength(200),TextInput::make('quantity')->integer()->minValue(1)->maxValue(10000)->required(),TextInput::make('unit_minor')->label('Unit price in minor currency units (e.g. cents)')->integer()->minValue(0)->maxValue(1000000000)->required()])->minItems(1)->maxItems(30)->columnSpanFull(),
 DatePicker::make('valid_until')->required(),Textarea::make('terms')->maxLength(4000),Select::make('status')->options(['draft'=>'Draft','issued'=>'Issued','withdrawn'=>'Withdrawn'])->default('draft')->required()
 ]);}
 public static function table(Table $table):Table{return $table->columns([TextColumn::make('reference')->searchable(),TextColumn::make('inquiry.reference'),TextColumn::make('currency'),TextColumn::make('total_minor')->formatStateUsing(fn($state)=>number_format($state/100,2)),TextColumn::make('status')->badge(),TextColumn::make('valid_until')->date()])->recordActions([EditAction::make(),Action::make('pdf')->label('PDF')->url(fn(Quotation $record)=>route('quotations.pdf',$record))->openUrlInNewTab()]);}
 public static function getPages():array{return ['index'=>QuotationResource\Pages\ListRecords::route('/'),'create'=>QuotationResource\Pages\CreateRecord::route('/create'),'edit'=>QuotationResource\Pages\EditRecord::route('/{record}/edit')];}
}
