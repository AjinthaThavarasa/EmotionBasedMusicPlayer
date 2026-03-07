<?php

namespace App\Models;
use App\Models\Song;

use Illuminate\Database\Eloquent\Model;

class Emotion extends Model
{
    public $timestamps = false;
    protected $fillable = ['id', 'name'];

    public function songs()
    {
        return $this->hasMany(Song::class);
    }
}
