<?php
namespace App\Filament\Widgets;
use App\Models\Inquiry;
use App\Filament\Resources\InquiryResource;
use Filament\Widgets\TableWidget;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
class FollowupQueue extends TableWidget{
 protected static bool $isLazy=false;
 protected static ?int $sort=3;
 protected static ?string $heading='Due follow-ups';
 protected int|string|array $columnSpan='full';
 public static function canView():bool{return in_array(auth()->user()?->role,['super_admin','administrator','sales_manager','sales_agent'],true);}
 public function table(Table $table):Table{return $table->query(Inquiry::query()->visibleTo(auth()->user())->dueForFollowUp())->columns([
 TextColumn::make('reference')->url(fn(Inquiry $record)=>InquiryResource::getUrl('edit',['record'=>$record])),
 TextColumn::make('name')->searchable(),TextColumn::make('status')->badge(),TextColumn::make('priority')->badge(),
 TextColumn::make('follow_up_at')->dateTime()->sortable()
 ])->defaultSort('follow_up_at','asc')->paginated([5,10,25]);}
}