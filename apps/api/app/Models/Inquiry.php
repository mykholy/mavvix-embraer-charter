<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
class Inquiry extends Model {
 public const STATUSES=['new','contacted','awaiting_information','qualified','under_review','quotation_preparing','quotation_sent','negotiation','closed_won','closed_lost','cancelled','spam'];
 protected $fillable=['reference','idempotency_key','type','name','email','phone','company','country','origin','destination','departure_date','requirements','locale','consented_at','status','priority','assigned_to','follow_up_at','internal_notes'];
 protected function casts():array{return ['departure_date'=>'date','consented_at'=>'datetime','follow_up_at'=>'datetime'];}
 public function scopeVisibleTo(\Illuminate\Database\Eloquent\Builder $query,User $user):\Illuminate\Database\Eloquent\Builder {
  return match($user->role){
   'super_admin','administrator','sales_manager'=>$query,
   'sales_agent'=>$query->where('assigned_to',$user->id),
   default=>$query->whereRaw('1 = 0')
  };
 }
 public function scopeDueForFollowUp(\Illuminate\Database\Eloquent\Builder $query):\Illuminate\Database\Eloquent\Builder {
  return $query->whereNotNull('follow_up_at')->where('follow_up_at','<=',now())->whereNotIn('status',['closed_won','closed_lost','cancelled','spam']);
 }
 public function customer(){return $this->belongsTo(Customer::class);}
 public function assignee(){return $this->belongsTo(User::class,'assigned_to');}
 protected static function booted():void {
  static::creating(function(self $inquiry){$inquiry->customer_id=Customer::fromInquiry($inquiry)->id;});
  static::updated(function(self $inquiry){
   foreach(['status','priority','assigned_to','follow_up_at'] as $field){
    if(!$inquiry->wasChanged($field))continue;
    $inquiry->activities()->create(['user_id'=>Auth::id(),'event'=>$field.'_changed','details'=>['from'=>$inquiry->getRawOriginal($field),'to'=>$inquiry->getAttributes()[$field]??null]]);
   }
  });
 }
 public function activities(){return $this->hasMany(InquiryActivity::class);}
}
