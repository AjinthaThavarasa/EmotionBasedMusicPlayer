<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
       protected $fillable = [
        'title',
        'description',
        'file_path',
        'emotion_id'
    ];

    // Relationship with Emotion
    public function emotion()
    {
        return $this->belongsTo(Emotion::class);
    }
}
