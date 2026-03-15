<?php

namespace App\Policies;

use App\Models\Comentari;
use App\Models\User;

class ComentariPolicy
{
    public function before(User $user, string $ability): bool|null
    {
        if ($user->isAdmin()) {
            return true;
        }
        return null;
    }

    // Qualsevol usuari autenticat pot crear comentaris
    // La comprovació real d'accés al ticket es fa al controller
    public function create(User $user): bool
    {
        return true;
    }

    // ADMIN/GESTOR poden esborrar qualsevol; la resta només els seus
    public function delete(User $user, Comentari $comentari): bool
    {
        if ($user->isGestor()) {
            return true;
        }
        return $comentari->autor_id === $user->id;
    }
}
