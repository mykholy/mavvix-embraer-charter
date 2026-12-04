<?php
namespace App\Policies;
use App\Models\User;
use App\Models\ContentEntry;
class ContentEntryPolicy {
 private function edit(User $u):bool{return in_array($u->role,['administrator','content_manager'],true);}
 public function viewAny(User $u):bool{return $this->edit($u)||$u->role==='viewer';}
 public function view(User $u,ContentEntry $r):bool{return $this->viewAny($u);}
 public function create(User $u):bool{return $this->edit($u);}
 public function update(User $u,ContentEntry $r):bool{return $this->edit($u);}
 public function delete(User $u,ContentEntry $r):bool{return $this->edit($u);}
}
