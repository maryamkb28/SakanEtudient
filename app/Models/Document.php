<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/Document.php
class Document extends Model
{
    protected $fillable = ['candidature_id', 'type', 'chemin'];

    public function candidature()
    {
        return $this->belongsTo(Candidature::class);
    }
}
