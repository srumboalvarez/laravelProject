<?php

namespace App\Models;

use App\CorreusEnum;
use Illuminate\Database\Eloquent\Model;

class ConfiguracioProjectes extends Model
{
    protected $table = 'configuracioprojectes';

    protected $fillable = [
        'projecte_id',
        'plantilla_correus',
        'notificacions_actives',
        'workflow_personalitzat',
        'requereix_aprovacio_client'
    ];

    protected $casts = ['plantilla_correus' => CorreusEnum::class];

    // Relacio 1:1 entre Configuracio - Projecte
    public function configuracioProjecte(){
        return $this->belongsTo(Projecte::class, 'projecte_id');
    }
}
