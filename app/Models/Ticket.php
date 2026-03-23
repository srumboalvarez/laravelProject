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
        'creador_id',
        'developer_id',
        'ticket_pare_id',
        'titol',
        'estat',
        'descripcio',
        'hores_estimades',
        'hores_reals',
        'data_creacio',
        'data_deadline',
        'data_tancament',
    ];
    protected $guarded = ['codi_ticket'];

    protected $casts = ['estat' => EstatTicketEnum::class];

    // Relacio 1:N entre Ticket - Projecte
    public function projecte(){
        return $this->belongsTo(Projecte::class, 'projecte_id');
    }

    // Relacio N:1 entre Ticket - User (creador)
    public function creador(){
        return $this->belongsTo(User::class, 'creador_id');
    }

    // Relacio N:1 entre Ticket - User (developer assignat) - Bloc A
    public function developer(){
        return $this->belongsTo(User::class, 'developer_id');
    }

    // Relacio 1:N entre Ticket - Comentari
    public function comentaris(){
        return $this->hasMany(Comentari::class);
    }

    // Relacio recursiva - Ticket pare - Bloc C
    public function pare(){
        return $this->belongsTo(Ticket::class, 'ticket_pare_id');
    }

    // Relacio recursiva - Tickets fills - Bloc C
    public function fills(){
        return $this->hasMany(Ticket::class, 'ticket_pare_id');
    }

    // Relacio 1:N entre Ticket - RegistreTemps - Bloc D
    public function registresTemps(){
        return $this->hasMany(RegistreTemps::class);
    }
}
