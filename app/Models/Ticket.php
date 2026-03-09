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
        'titol',
        'estat',
        'descripcio',
        'hores_estimades',
        'hores_reals',
        'data_creacio',
        'data_deadline',
        'data_tancament'
    ];
    protected $guarded = ['codi_ticket'];

    protected $casts = ['estat' => EstatTicketEnum::class];

    // Relacio 1:N entre Ticket - Projecte
    public function projecte(){
        return $this->belongsTo(Projecte::class, 'projecte_id');
    }

    // Relacio 1:N entre Ticket - User (creador)
    public function creador(){
        return $this->belongsTo(User::class, 'creador_id');
    }

    // Relacio 1:N entre Ticket - Comentari
    public function comentaris(){
        return $this->hasMany(Comentari::class);
    }
}
