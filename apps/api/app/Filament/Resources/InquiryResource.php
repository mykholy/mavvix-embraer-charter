<?php
namespace App\Filament\Resources;
use App\Models\Inquiry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput,Textarea,Select,Toggle,Repeater,FileUpload,DateTimePicker,KeyValue};
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Illuminate\Database\Eloquent\Builder;
class InquiryResource extends Resource {
 protected static ?string $model=Inquiry::class;
 public static function form(Schema $schema):Schema{return $schema->components([TextInput::make('reference')->disabled(),TextInput::make('name')->disabled(),TextInput::make('email')->disabled(),TextInput::make('phone')->disabled(),TextInput::make('company')->disabled(),TextInput::make('origin')->disabled(),TextInput::make('destination')->disabled(),Textarea::make('requirements')->disabled()->columnSpanFull(),Select::make('status')->options(array_combine(Inquiry::STATUSES,Inquiry::STATUSES))->required(),Select::make('priority')->options(['normal'=>'Normal','high'=>'High','low'=>'Low'])->required(),Select::make('assigned_to')->relationship('assignee','name')->searchable()->disabled(fn()=>auth()->user()->role==='sales_agent'),DateTimePicker::make('follow_up_at'),Textarea::make('internal_notes')->columnSpanFull()]);}
 public static function table(Table $table):Table{return $table->columns([TextColumn::make('reference')->searchable(),TextColumn::make('name')->searchable(),TextColumn::make('type')->badge(),TextColumn::make('status')->badge(),TextColumn::make('assignee.name'),TextColumn::make('created_at')->dateTime()->sortable()])->recordActions([EditAction::make()]);}
 public static function getEloquentQuery():Builder{$q=parent::getEloquentQuery();return auth()->user()->role==='sales_agent'?$q->where('assigned_to',auth()->id()):$q;}
 public static function getPages():array{return ['index'=>InquiryResource\Pages\ListRecords::route('/'),'edit'=>InquiryResource\Pages\EditRecord::route('/{record}/edit')];}
}
