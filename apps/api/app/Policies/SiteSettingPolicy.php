<?php
namespace App\Policies;
use App\Models\User;
use App\Models\SiteSetting;
class SiteSettingPolicy {
 public function viewAny(User $u):bool{return $u->role==='administrator';}
 public function view(User $u,SiteSetting $r):bool{return $this->viewAny($u);}
 public function create(User $u):bool{return false;}
 public function update(User $u,SiteSetting $r):bool{return $this->viewAny($u);}
 public function delete(User $u,SiteSetting $r):bool{return false;}
}
