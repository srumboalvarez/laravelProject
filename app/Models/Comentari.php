<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comentari extends Model
{
    use HasFactory;
    protected $table = 'comentaris';

    protected $fillable = [
        'ticket_id',
        'autor_id',
        'text',
    ];

    // Relacio 1:N entre Ticket - Comentari
    public function ticket(){
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    // Relacio 1:N entre Ticket - User (creador)
    public function autor(){
        return $this->belongsTo(User::class, 'autor_id');
    }
}
