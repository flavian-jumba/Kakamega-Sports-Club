<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingSession extends Model
{

     protected $fillable = ['sport_type', 'trainer_id', 'title', 'description', 'price', 'duration', 'schedule', 'status'];

    protected $casts = [
        'schedule' => 'array',
        'price' => 'decimal:2'
    ];

    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /** @use HasFactory<\Database\Factories\TrainingSessionFactory> */
    use HasFactory;
}
