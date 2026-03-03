<?php

namespace App\Models;

use App\EstatTicketEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;
    protected $table = 'tickets';

    protected $fillable = [
        'projecte_id',
        'codi_ticket',
        'titol',
        'descripcio',
    ];

    protected $casts = ['estat' => EstatTicketEnum::class];

    // Relacio 1:N entre Ticket - Projecte
    public function projecte(){
        return $this->belongsTo(Projecte::class);
    }

    // Relacio 1:N entre Ticket - User (creador)
    public function creador(){
        return $this->belongsTo(User::class);
    }
}
