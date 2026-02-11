<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmotionLog extends Model
{
    protected $fillable = [
        'user_id',
        'mood_id',
        'confidence',
        'image_path',
    ];
}
