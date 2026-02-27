<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;
    protected $table = 'clients';

    protected $fillable = [
        'nom',
        'cif',
        'email_contacte',
        'telefon',
        'direccio',
        'actiu'
    ];

    // Relacio 1:N entre Client - Projecte
    public function projectes(){
        return $this->hasMany(Projecte::class);
    }

    public function numero_projectes(){
        return $this->projectes()->count();
    }

    public function esta_actiu(){
        return $this->actiu;
    }

    public function getId(){
        return $this->id;
    }
}
