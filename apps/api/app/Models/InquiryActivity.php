<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class InquiryActivity extends Model {protected $fillable=['user_id','event','details'];protected function casts():array{return ['details'=>'array'];}}
