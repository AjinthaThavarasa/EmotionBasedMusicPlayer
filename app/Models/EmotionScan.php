<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmotionScan extends Model
{
     protected $fillable = [
        'user_id',
        'emotion',
        'confidence',
        'source',
    ];
public function user()
    {
        return $this->belongsTo(User::class);
    }
}
