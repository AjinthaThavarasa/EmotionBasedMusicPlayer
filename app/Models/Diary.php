<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Diary extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'mood',
        'content'
    ];

    // 🔐 Encrypt before saving to database
    public function setContentAttribute($value)
    {
        $this->attributes['content'] = encrypt($value);
    }

    // 🔓 Decrypt when reading from database
    public function getContentAttribute($value)
    {
        return decrypt($value);
    }
}
