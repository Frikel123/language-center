<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Groupe extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'capacite',
        'date_debut',
        'date_fin',
        'professeur_id',
    ];

    /**
     * Get the professeur that manages the Groupe.
     */
    public function professeur()
    {
        return $this->belongsTo(Professeur::class);
    }

    /**
     * Get the etudiants for the Groupe.
     */
    public function etudiants()
    {
        return $this->hasMany(Etudiant::class);
    }
    
}
