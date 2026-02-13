<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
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
}
