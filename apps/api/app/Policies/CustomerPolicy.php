<?php
namespace App\Policies;
use App\Models\{User,Customer};
class CustomerPolicy{
 public function viewAny(User $u):bool{return in_array($u->role,['administrator','sales_manager'],true);}
 public function view(User $u,Customer $c):bool{return $this->viewAny($u);}
 public function update(User $u,Customer $c):bool{return $this->viewAny($u);}
 public function create(User $u):bool{return false;}
 public function delete(User $u,Customer $c):bool{return false;}
}