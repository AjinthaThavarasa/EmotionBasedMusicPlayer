<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    protected $fillable = ['title', 'artist', 'mp3_url', 'emotion_id'];

    public function emotion()
    {
        return $this->belongsTo(Emotion::class, 'emotion_id');
    }
}
