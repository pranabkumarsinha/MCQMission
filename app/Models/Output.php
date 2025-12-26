<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Output extends Model
{
    use HasFactory;

    protected $fillable = [
        'roll_no',
        'name',
        'mobile',
        'test_id',
        'test_name',
        'subject_code',
        'qno',
        'correct',
        'incorrect',
        'marks',
        ];
}
