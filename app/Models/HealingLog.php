<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HealingLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'initial_emotion',
        'final_emotion',
        'satisfied',
        'improved',
        'attempt_number',
    ];

    protected $casts = [
        'satisfied' => 'boolean',
        'improved'  => 'boolean',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
