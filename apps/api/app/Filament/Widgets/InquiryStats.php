<?php
namespace App\Filament\Widgets;
use App\Models\Inquiry;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
class InquiryStats extends StatsOverviewWidget {
 public static function canView():bool{return in_array(auth()->user()?->role,['super_admin','administrator','sales_manager'],true);}
 protected function getStats():array{return [Stat::make('Total inquiries',Inquiry::count()),Stat::make('New',Inquiry::where('status','new')->count()),Stat::make('Qualified',Inquiry::where('status','qualified')->count()),Stat::make('Closed won',Inquiry::where('status','closed_won')->count())];}
}
