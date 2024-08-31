<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Professeur extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'cin',
        'tel',
        'email',
        'image'
    ];

    /**
     * Get the groupes managed by the Professeur.
     */
    public function groupes()
    {
        return $this->hasMany(Groupe::class);
    }

    /**
     * Get the cours taught by the Professeur.
     */
    public function cours()
    {
        return $this->hasMany(Cours::class);
    }
}
