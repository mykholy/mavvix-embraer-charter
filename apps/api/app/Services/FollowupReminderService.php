<?php
namespace App\Services;
use App\Models\{Inquiry,User};
use Illuminate\Support\Facades\DB;
use Filament\Notifications\Notification;
class FollowupReminderService{
 public function sendDue():int{
  $sent=0;
  Inquiry::query()->dueForFollowUp()->whereNotNull('assigned_to')->lazyById(100)->each(function(Inquiry $candidate)use(&$sent){
   $sent+=DB::transaction(function()use($candidate){
    $inquiry=Inquiry::query()->dueForFollowUp()->lockForUpdate()->find($candidate->id);
    if(!$inquiry||!$inquiry->assigned_to)return 0;
    $user=User::find($inquiry->assigned_to);
    if(!$user||!in_array($user->role,['super_admin','administrator','sales_manager','sales_agent'],true))return 0;
    $key=hash('sha256',$inquiry->id.'|'.$user->id.'|'.$inquiry->follow_up_at->utc()->format('Y-m-d H:i:s'));
    if(!DB::table('followup_receipts')->insertOrIgnore(['receipt_key'=>$key,'inquiry_id'=>$inquiry->id,'user_id'=>$user->id,'created_at'=>now(),'updated_at'=>now()]))return 0;
    Notification::make()->title('Follow-up due / متابعة مستحقة')->body('Review your assigned inquiries. / راجع الطلبات المسندة إليك.')->warning()->sendToDatabase($user);
    return 1;
   });
  });
  return $sent;
 }
}