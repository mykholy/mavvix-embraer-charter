<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
class Inquiry extends Model {
 public const STATUSES=['new','contacted','awaiting_information','qualified','under_review','quotation_preparing','quotation_sent','negotiation','closed_won','closed_lost','cancelled','spam'];
 protected $fillable=['reference','idempotency_key','type','name','email','phone','company','country','origin','destination','departure_date','requirements','locale','consented_at','status','priority','assigned_to','follow_up_at','internal_notes'];
 protected function casts():array{return ['departure_date'=>'date','consented_at'=>'datetime','follow_up_at'=>'datetime'];}
 public function assignee(){return $this->belongsTo(User::class,'assigned_to');}
 protected static function booted():void {static::updated(function(self $inquiry){if($inquiry->wasChanged('status'))$inquiry->activities()->create(['user_id'=>Auth::id(),'event'=>'status_changed','details'=>['from'=>$inquiry->getOriginal('status'),'to'=>$inquiry->status]]);});}
 public function activities(){return $this->hasMany(InquiryActivity::class);}
}
