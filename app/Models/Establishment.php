<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Establishment extends Model
{
    protected $fillable = [
        'name',
        'city',
        'address',
        'type',
    ];

    public function listings()
    {
        return $this->hasMany(Listing::class);
    }
}
