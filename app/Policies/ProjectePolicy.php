<?php

namespace App\Policies;

use App\Models\Projecte;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProjectePolicy
{

    // Before com a comprovacio global
    public function before(User $user, string $ability){
        if($user->isAdmin()){
            return true;
        }
        return null;
    }

    /**
     * Determine whether the user can view any models.
     */

    // Usuaris autenticats poden veure el llistat
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Projecte $projecte): bool
    {
        if ($user->isGestor()) {
            return true;
        }
        // DEV: només si és membre del projecte (taula pivot projecte_user)
        if ($user->isDev()) {
            return $projecte->desenvolupadors()->where('users.id', $user->id)->exists();
        }
        // CLIENT: només si el projecte pertany al seu client
        if ($user->isClient()) {
            return $projecte->client_id === $user->client_id;
        }
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isGestor();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Projecte $projecte): bool
    {
        return $user->isGestor();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Projecte $projecte): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Projecte $projecte): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Projecte $projecte): bool
    {
        return false;
    }
}
