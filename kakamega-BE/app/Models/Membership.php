<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    protected $fillable = ['name', 'description', 'price', 'benefits', 'status'];

    protected $casts = [
        'benefits' => 'array',
        'price' => 'decimal:2'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
    
    /** @use HasFactory<\Database\Factories\MembershipFactory> */
    use HasFactory;
}
