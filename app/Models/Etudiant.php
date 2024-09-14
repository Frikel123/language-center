<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'date_naissance',
        'cin',
        'email',
        'date_ins',
        'tel',
        'groupe_id',
    ];

    /**
     * Get the groupe that owns the Etudiant.
     */
    public function groupe()
    {
        return $this->belongsTo(Groupe::class);
    }


    public static function getEtudiantsByAGivenGroup($groupId)
    {
        return Etudiant::where('groupe_id', $groupId)->get();
    }
}
