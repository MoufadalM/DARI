<?php
namespace App\Policies;
use App\Models\Property; use App\Models\User;
class PropertyPolicy { public function update(User $user, Property $property): bool { return $user->role==='admin' || ($user->role==='seller' && $property->user_id===$user->id); } public function delete(User $user, Property $property): bool { return $this->update($user,$property); } }
