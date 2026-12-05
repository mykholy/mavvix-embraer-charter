<?php
namespace App\Http\Controllers;
use App\Models\Inquiry;
use Illuminate\Support\Facades\Gate;
class InquiryExportController{
 private function safeCell(mixed $value):string{
  $cell=(string)($value??'');
  return preg_match('/^[\x00-\x20]*[=+@-]/u',$cell)||preg_match('/^[\t\r\n]/',$cell)?"'".$cell:$cell;
 }
 public function __invoke(){
  Gate::authorize('viewAny',Inquiry::class);
  $user=auth()->user();
  abort_unless(in_array($user->role,['super_admin','administrator','sales_manager','sales_agent'],true),403);
  return response()->streamDownload(function()use($user){
   $out=fopen('php://output','w');
   fputcsv($out,['Reference','Name','Company','Email','Phone','Type','Status','Priority','Follow up (UTC)','Created (UTC)'],',','"','');
   Inquiry::query()->visibleTo($user)->lazyById(200)->each(function(Inquiry $i)use($out){
    fputcsv($out,array_map(fn($v)=>$this->safeCell($v),[$i->reference,$i->name,$i->company,$i->email,$i->phone,$i->type,$i->status,$i->priority,$i->follow_up_at?->utc()->toDateTimeString(),$i->created_at?->utc()->toDateTimeString()]),',','"','');
   });
   fclose($out);
  },'charter-inquiries.csv',['Content-Type'=>'text/csv; charset=UTF-8','Cache-Control'=>'private, no-store']);
 }
}
