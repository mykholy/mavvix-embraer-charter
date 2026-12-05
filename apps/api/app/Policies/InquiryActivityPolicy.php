<?php
namespace App\Policies;
use App\Models\{User,InquiryActivity};
use Illuminate\Support\Facades\Gate;
class InquiryActivityPolicy{
 public function viewAny(User $u):bool{return in_array($u->role,['super_admin','administrator','sales_manager','sales_agent'],true);}
 public function view(User $u,InquiryActivity $a):bool{return $a->inquiry&&Gate::forUser($u)->allows('view',$a->inquiry);}
 public function create(User $u):bool{return false;}
 public function update(User $u,InquiryActivity $a):bool{return false;}
 public function delete(User $u,InquiryActivity $a):bool{return false;}
}
