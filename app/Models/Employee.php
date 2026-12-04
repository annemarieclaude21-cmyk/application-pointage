<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = ['nom', 'prenom', 'matricule'];

    public function pointages(): HasMany
    {
        return $this->hasMany(Pointage::class);
    }
}