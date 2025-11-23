<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['title', 'type', 'date', 'time', 'description', 'image', 'fee', 'capacity'];

    protected $casts = [
        'date' => 'date',
        'fee' => 'decimal:2'
    ];

    public function registrations()
    {
        return $this->hasMany(Booking::class);
    }
    
    /** @use HasFactory<\Database\Factories\EventFactory> */
    use HasFactory;
}
