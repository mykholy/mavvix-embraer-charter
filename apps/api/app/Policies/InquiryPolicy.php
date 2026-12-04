<?php
namespace App\Policies;
use App\Models\User;
use App\Models\Inquiry;
class InquiryPolicy {
 public function viewAny(User $u):bool{return in_array($u->role,['administrator','sales_manager','sales_agent'],true);}
 public function view(User $u,Inquiry $r):bool{return in_array($u->role,['administrator','sales_manager'],true)||($u->role==='sales_agent'&&$r->assigned_to===$u->id);}
 public function update(User $u,Inquiry $r):bool{return $this->view($u,$r);}
 public function create(User $u):bool{return false;}
 public function delete(User $u,Inquiry $r):bool{return false;}
}
