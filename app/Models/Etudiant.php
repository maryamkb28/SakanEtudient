<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/Etudiant.php
class Etudiant extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['nom', 'prenom', 'email', 'telephone', 'date_naissance', 'cin', 'password'];
    protected $hidden = ['password', 'remember_token'];

    public function candidatures()
    {
        return $this->hasMany(Candidature::class);
    }
}
