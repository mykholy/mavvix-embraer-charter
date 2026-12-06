<?php
namespace App\Filament\Widgets;
use App\Models\Inquiry;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
class InquiryStats extends StatsOverviewWidget {
 protected static bool $isLazy=false;
 protected static ?int $sort=1;
 public static function canView():bool{return in_array(auth()->user()?->role,['super_admin','administrator','sales_manager','sales_agent'],true);}
 protected function getStats():array{
  $q=Inquiry::query()->visibleTo(auth()->user());
  $total=(clone $q)->count();$won=(clone $q)->where('status','closed_won')->count();
  $closed=(clone $q)->whereIn('status',['closed_won','closed_lost'])->count();
  return [Stat::make('Total inquiries',$total)->description('All visible inquiries')->icon('heroicon-o-inbox-stack'),Stat::make('New',(clone $q)->where('status','new')->count())->description('Awaiting first review')->icon('heroicon-o-inbox')->color('info'),Stat::make('Qualified',(clone $q)->where('status','qualified')->count()),Stat::make('Due follow-ups',(clone $q)->dueForFollowUp()->count())->description('Open inquiries requiring attention')->icon('heroicon-o-clock')->color('warning'),Stat::make('Closed won',$won)->color('success'),Stat::make('Closed-deal win rate',$closed?number_format(100*$won/$closed,1).'%':'—')->description('Won / (won + lost)')];
 }
}
