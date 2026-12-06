<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Customer extends Model{
 protected $fillable=['email','email_key','name','phone','company','country','locale','notes'];
 protected $hidden=['email_key'];
 public function inquiries(){return $this->hasMany(Inquiry::class);}
 public static function fromInquiry(Inquiry $inquiry):self{
  return self::firstOrCreate(['email_key'=>hash('sha256',mb_strtolower(trim($inquiry->email)))],$inquiry->only(['email','name','phone','company','country','locale']));
 }
 protected static function booted():void{
  static::deleting(fn()=>throw new \LogicException('Customer deletion requires a reviewed retention workflow.'));
 }
}