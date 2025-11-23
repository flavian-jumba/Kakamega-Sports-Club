<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $fillable = ['name', 'description', 'images', 'features', 'open_hours', 'status'];

    protected $casts = [
        'images' => 'array',
        'features' => 'array',
        'open_hours' => 'array'
    ];

    public function gallery()
    {
        return $this->hasMany(GalleryItem::class);
    }
    
    /** @use HasFactory<\Database\Factories\FacilityFactory> */
    use HasFactory;
}
