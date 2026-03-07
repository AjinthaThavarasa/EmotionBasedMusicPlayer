<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
     protected $fillable = [
        'title',
        'emotion_id',
        'file',
        'image',
    ];

    // Relationship with Emotion
    public function emotion()
    {
        return $this->belongsTo(Emotion::class);
    }
}
