<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Backup extends Model
{
    use HasFactory;

    protected $fillable = [
        'test_id',
        'test_name',
        'roll_no',
        'name',
        'question_id',
        'question',
        'option1',
        'option2',
        'option3',
        'option4',
        'solution',
        'answer',
        'reply',
        'subject_code',
    ];
}
