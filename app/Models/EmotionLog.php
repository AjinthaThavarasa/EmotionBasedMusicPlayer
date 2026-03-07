<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmotionLog extends Model
{
    protected $fillable = [
        'user_id',
        'old_emotion',
        'old_confidence',
        'new_emotion',
        'new_confidence',
        'improvement',
        'source'
    ];

     public function user()
    {
        return $this->belongsTo(User::class);
    }
}
