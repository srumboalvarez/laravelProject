<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\RolsEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    protected $table = 'users';
    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
        'tarifa_hora',
        'client_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'rol' => RolsEnum::class
        ];
    }

    // Relacio 1:N entre User[gestor] - Projecte
    public function projectesGestionats(){
        return $this->hasMany(Projecte::class, 'gestor_id');
    }

    // Relacio N:N entre User[desenvolupador] - Projecte
    public function projectesDesenvolupats(){
        return $this->belongsToMany(Projecte::class, 'projecte_user')->withTimestamps();
    }

    // Relacio N:1 entre User[client] - Client
    public function usuarisClients()
    {
        return $this->hasOne(Client::class, 'client_id');
    }

    // Relacio 1:N entre User[creador] - Ticket
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    // Relacio 1:N entre User[autor] - Comentari
    public function comentaris(){
        return $this->hasMany(Comentari::class);
    }

    public function getId(){
        return $this->id;
    }

    public function getNom(){
        return $this->name;
    }

    public function isAdmin() : bool
    {
        return $this->rol === RolsEnum::ADMIN;
    }

    public function isGestor() : bool{
        return $this->rol === RolsEnum::GESTOR;
    }

    public function isDev(): bool
    {
        return $this->rol === RolsEnum::DESENVOLUPADOR;
    }

    public function isClient(): bool
    {
        return $this->rol === RolsEnum::CLIENT;
    }
}
