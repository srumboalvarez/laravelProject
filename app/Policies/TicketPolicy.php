<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function before(User $user, string $ability): bool|null
    {
        if ($user->isAdmin()) {
            return true;
        }
        return null;
    }

    // Mètode privat d'ajuda: comprova si el user té accés al projecte del ticket
    private function teAccesAlProjecte(User $user, Ticket $ticket): bool
    {
        $projecte = $ticket->projecte;

        if ($user->isGestor()) {
            return true;
        }
        if ($user->isDev()) {
            return $projecte->desenvolupadors()->where('users.id', $user->id)->exists();
        }
        if ($user->isClient()) {
            return $projecte->client_id === $user->client_id;
        }
        return false;
    }

    public function viewAny(User $user): bool
    {
        return true; // El controller filtrarà
    }

    public function view(User $user, Ticket $ticket): bool
    {
        return $this->teAccesAlProjecte($user, $ticket);
    }

    public function create(User $user): bool
    {
        return $user->isGestor() || $user->isDev();
    }

    public function update(User $user, Ticket $ticket): bool
    {
        if ($user->isGestor()) {
            return true;
        }
        if ($user->isDev()) {
            return $ticket->projecte->desenvolupadors()
                ->where('users.id', $user->id)->exists();
        }
        return false;
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        return $user->isGestor();
    }
}
