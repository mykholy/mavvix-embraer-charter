<?php
namespace App\Filament\Resources;
use App\Models\Inquiry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput,Textarea,Select,Toggle,Repeater,FileUpload,DateTimePicker,KeyValue};
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Tables\Filters\{Filter,SelectFilter};
use Illuminate\Database\Eloquent\Builder;
class InquiryResource extends Resource {
 protected static ?string $model=Inquiry::class;
 public static function form(Schema $schema):Schema{return $schema->components([TextInput::make('reference')->disabled(),TextInput::make('name')->disabled(),TextInput::make('email')->disabled(),TextInput::make('phone')->disabled(),TextInput::make('company')->disabled(),TextInput::make('origin')->disabled(),TextInput::make('destination')->disabled(),Textarea::make('requirements')->disabled()->columnSpanFull(),Select::make('status')->options(array_combine(Inquiry::STATUSES,Inquiry::STATUSES))->required(),Select::make('priority')->options(['normal'=>'Normal','high'=>'High','low'=>'Low'])->required(),Select::make('assigned_to')->relationship('assignee','name',fn(Builder $query)=>$query->whereIn('role',['super_admin','administrator','sales_manager','sales_agent']))->searchable()->disabled(fn()=>auth()->user()->role==='sales_agent'),DateTimePicker::make('follow_up_at'),Textarea::make('internal_notes')->columnSpanFull()]);}
 public static function table(Table $table):Table{return $table->columns([TextColumn::make('reference')->searchable(),TextColumn::make('name')->searchable(),TextColumn::make('type')->badge(),TextColumn::make('status')->badge(),TextColumn::make('assignee.name'),TextColumn::make('priority')->badge(),TextColumn::make('follow_up_at')->dateTime()->sortable(),TextColumn::make('created_at')->dateTime()->sortable()])->defaultSort('created_at','desc')->filters([SelectFilter::make('status')->options(array_combine(Inquiry::STATUSES,Inquiry::STATUSES)),SelectFilter::make('type')->options(['cargo'=>'Cargo','private'=>'Private','business'=>'Business','general'=>'General']),SelectFilter::make('priority')->options(['normal'=>'Normal','high'=>'High','low'=>'Low']),Filter::make('due_follow_up')->label('Due follow-ups')->query(fn(Builder $query)=>$query->dueForFollowUp())])->recordActions([EditAction::make()]);}
 public static function getEloquentQuery():Builder{return parent::getEloquentQuery()->visibleTo(auth()->user());}
 public static function getRelations():array{return [InquiryResource\RelationManagers\ActivitiesRelationManager::class];}
 public static function getPages():array{return ['index'=>InquiryResource\Pages\ListRecords::route('/'),'edit'=>InquiryResource\Pages\EditRecord::route('/{record}/edit')];}
}
