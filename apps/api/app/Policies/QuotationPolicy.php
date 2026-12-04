<?php
namespace App\Policies;
use App\Models\User;
use App\Models\Quotation;
class QuotationPolicy {
 public function viewAny(User $u):bool{return in_array($u->role,['administrator','sales_manager'],true);}
 public function view(User $u,Quotation $q):bool{return $this->viewAny($u);}
 public function create(User $u):bool{return $this->viewAny($u);}
 public function update(User $u,Quotation $q):bool{return $this->viewAny($u);}
 public function delete(User $u,Quotation $q):bool{return false;}
}
