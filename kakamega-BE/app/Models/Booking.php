<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
        protected $fillable = [
        'user_id',
        'training_session_id',
        'event_id',
        'tournament_id',
        'date',
        'time',
        'payment_status',
        'payment_reference',
        'status'
    ];

    protected $casts = [
        'date' => 'date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function trainingSession()
    {
        return $this->belongsTo(TrainingSession::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }
    
    /** @use HasFactory<\Database\Factories\BookingFactory> */
    use HasFactory;
}
