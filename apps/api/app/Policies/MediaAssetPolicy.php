<?php
namespace App\Policies;
use App\Models\{User,MediaAsset};
class MediaAssetPolicy{
 private function edit(User $user):bool{return in_array($user->role,['administrator','content_manager'],true);}
 public function viewAny(User $user):bool{return $this->edit($user)||$user->role==='viewer';}
 public function view(User $user,MediaAsset $asset):bool{return $this->viewAny($user);}
 public function create(User $user):bool{return $this->edit($user);}
 public function update(User $user,MediaAsset $asset):bool{return $this->edit($user);}
 public function delete(User $user,MediaAsset $asset):bool{return false;}
}
