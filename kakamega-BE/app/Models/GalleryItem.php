<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $fillable = ['title', 'category', 'image', 'facility_id', 'description'];

    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }
    
    
    /** @use HasFactory<\Database\Factories\GalleryItemFactory> */
    use HasFactory;
}
