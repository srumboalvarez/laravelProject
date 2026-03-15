<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ClientPolicy
{

    // Si l'usuari es ADMIN, aprova tot sense comprovar res
    public function before(User $user, string $ability)
    {
        if($user->isAdmin()) {
            return true;
        }
        return null;
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isGestor();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Client $client): bool
    {
        if($user->isGestor()) {
            return true;
        }

        // CLIENT nomes pot veure el seu propi client
        if($user->isClient()){
            return $user->client_id === $client->id;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */

    // Puede crear cliente nuevo o no?
    public function create(User $user): bool
    {
        return $user->isGestor();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Client $client): bool
    {
        return $user->isGestor();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Client $client): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Client $client): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Client $client): bool
    {
        return false;
    }
}
