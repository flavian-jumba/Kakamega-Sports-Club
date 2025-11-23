<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
     protected $fillable = ['name', 'sport_type', 'bio', 'phone', 'image', 'experience_years'];

    public function sessions()
    {
        return $this->hasMany(TrainingSession::class);
    }
    
    /** @use HasFactory<\Database\Factories\TrainerFactory> */
    use HasFactory;
}
