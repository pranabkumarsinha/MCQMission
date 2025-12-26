<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject_code',
        'chapter_code',
        'author',
        'email',
        'comments',
        'reply',
        'publish',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_code', 'id');
    }

    public function chapter()
    {
        return $this->belongsTo(Chapter::class, 'chapter_code', 'id');
    }
}
