<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/Candidature.php
class Candidature extends Model
{
    protected $fillable = ['etudiant_id', 'concours', 'statut', 'note_ecrit', 'note_oral'];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
