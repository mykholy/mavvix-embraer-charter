<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class Quotation extends Model {
 protected $fillable=['inquiry_id','currency','items','valid_until','terms','status'];
 protected function casts():array{return ['items'=>'array','valid_until'=>'date','total_minor'=>'integer'];}
 public function inquiry(){return $this->belongsTo(Inquiry::class);}
 protected static function booted():void {
 static::creating(fn(self $q)=>$q->reference=(string)Str::uuid());
 static::saving(function(self $q){
 if(!in_array($q->currency,['USD','EUR','GBP','EGP','AED','SAR'],true)||!in_array($q->status,['draft','issued','withdrawn'],true))throw ValidationException::withMessages(['currency'=>'Invalid currency or quotation status.']);
 if(!is_array($q->items)||count($q->items)<1||count($q->items)>30)throw ValidationException::withMessages(['items'=>'Add 1 to 30 line items.']);
 $sum=0;$items=[];
 foreach($q->items as $item){
 $desc=trim((string)($item['description']??''));
 $qty=filter_var($item['quantity']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>10000]]);
 $price=filter_var($item['unit_minor']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>0,'max_range'=>1000000000]]);
 if($desc===''||mb_strlen($desc)>200||$qty===false||$price===false)throw ValidationException::withMessages(['items'=>'Invalid line item.']);
 $items[]=['description'=>$desc,'quantity'=>$qty,'unit_minor'=>$price];$sum+=$qty*$price;
 }
 $q->items=$items;$q->total_minor=$sum;
 });
 }
}
