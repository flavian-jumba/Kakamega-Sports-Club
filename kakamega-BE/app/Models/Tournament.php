<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tournament extends Model
{
   protected $fillable = ['title', 'sport_type', 'start_date', 'end_date', 'rules', 'fee', 'image', 'slots'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'fee' => 'decimal:2'
    ];

    public function registrations()
    {
        return $this->hasMany(Booking::class);
    }
   
    /** @use HasFactory<\Database\Factories\TournamentFactory> */
    use HasFactory;
}
