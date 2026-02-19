<?php

namespace App\Models;

use App\EstatsEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Projecte extends Model
{
    use HasFactory;
    protected $table = 'projectes';
    protected $fillable = [
        'client_id',
        'gestor_id',
        'nom',
        'descripcio',
        'data_inici',
        'data_fi_prevista',
        'data_fi_real',
        'pressupost_hores_estimades',
        'pressupost_hores_reals'
    ];

    protected $guarded = ['codi_projecte'];
    protected $casts = ['estat' => EstatsEnum::class];

    // Relacio N:1 entre Projecte - Client
    public function client(){
        return $this->belongsTo(Client::class, 'client_id');
    }
    // Relacio N:1 entre Projecte - User[gestor]
    public function gestor(){
        return $this->belongsTo(User::class, 'gestor_id');
    }
    // Relacio N:M entre Projecte - User[desenvolupador]
    public function desenvolupadors(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    protected static function booted(){
        static::created(function($projecte){
            $year = date('Y');
            $projecte->codi_projecte = 'PROJ-' . $year . str_pad($projecte->id, 3, '0', STR_PAD_LEFT);
            $projecte->save();
        });
    }
}
