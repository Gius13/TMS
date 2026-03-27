<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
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
    protected $fillable = [
        'name',
        'password',
        'ruolo',
        'matricola',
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

    /*
    |--------------------------------------------------------------------------
    | CONTROLLO RUOLI E PERMESSI
    |--------------------------------------------------------------------------
    */

    /**
     * Verifica se l'utente è Amministratore (Potere assoluto)
     */
    public function isAdmin()
    {
        return $this->ruolo === 'admin';
    }

    /**
     * Verifica se l'utente appartiene all'Ufficio (Visualizza e Inserisce)
     */
    public function isUfficio()
    {
        return $this->ruolo === 'ufficio';
    }

    /**
     * Verifica se l'utente è un Operaio (Solo produzione e stampa)
     */
    public function isOperaio()
    {
        return $this->ruolo === 'operaio';
    }

    /**
     * Determina se l'utente può accedere alle sezioni gestionali (Admin e Ufficio)
     * Utile per mostrare i link nella barra di navigazione.
     */
    public function canManage()
    {
        return in_array($this->ruolo, ['admin', 'ufficio']);
    }

    /**
     * Determina se l'utente ha permessi di scrittura critica (Solo Admin)
     * Utile per mostrare i tasti Modifica ed Elimina.
     */
    public function canFullControl()
    {
        return $this->ruolo === 'admin';
    }
}
