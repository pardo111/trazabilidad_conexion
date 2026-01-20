<?php

namespace App\Models\personas_module;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\personas_module\Personas;
use App\Models\personas_module\Permisos;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $visible = [
        'email',
        "id_persona",
        "id",
        "persona",
        "permisos",
        'foto_perfil',
        'updated_at'
    ];
    protected $table = 'users'; // o el nombre REAL de la tabla

    protected $fillable = [
        'email',
        'password',
        'id_persona'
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
        ];
    }



    //metodos para aplicar jwt
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }



    /*
    relaciones de la entidad
     */
    public function persona()
    {
        return $this->belongsTo(Personas::class, 'id_persona', "id");
    }


    public function permisos()
    {
        return $this->belongsToMany(
            Permisos::class,
            'usuarios_permisos', // Tabla pivote    
            'id_user',            // FK local
            'id_permisos'          // FK relacionada
        );
    }


    public function scopeDatos($query)
    {
        return $query->select('email', 'created_at')
            ->activo()
            ->orderBy("id");
    }

    public function scopeActivo($query)
    {
        return $query->where('estado', 'activo');
    }
}
