<?php

namespace App\Models;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pointage extends Model
{ 
    public function getDureeAttribute(): ?string
{
    if (!$this->heure_depart) {
        return null;
    }

    $minutes = (int) abs(
        Carbon::parse($this->heure_arrivee)->diffInMinutes(Carbon::parse($this->heure_depart))
    );

    return intdiv($minutes, 60) . 'h ' . str_pad($minutes % 60, 2, '0', STR_PAD_LEFT) . 'min';
}
    protected $fillable = ['employee_id', 'date', 'heure_arrivee', 'heure_depart'];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}