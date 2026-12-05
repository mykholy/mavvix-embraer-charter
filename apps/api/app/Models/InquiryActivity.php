<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class InquiryActivity extends Model {public function inquiry(){return $this->belongsTo(Inquiry::class);}protected $fillable=['user_id','event','details'];protected function casts():array{return ['details'=>'array'];}}
