<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'professeur_id',
        'image'
    ];

    /**
     * Get the professeur that owns the Cours.
     */
    public function professeur()
    {
        return $this->belongsTo(Professeur::class);
    }
}
