<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['title', 'content', 'author_id', 'image', 'tags', 'published_at'];

    protected $casts = [
        'tags' => 'array',
        'published_at' => 'datetime'
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
    
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;
}
