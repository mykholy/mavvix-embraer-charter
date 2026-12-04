<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ContentEntry extends Model {
 protected $fillable=['kind','slug','title','summary','sections','seo','metadata','image','status','featured','sort_order'];
 protected function casts(): array {return ['title'=>'array','summary'=>'array','sections'=>'array','seo'=>'array','metadata'=>'array','featured'=>'boolean'];}
}
