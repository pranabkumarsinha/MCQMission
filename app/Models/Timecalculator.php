<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timecalculator extends Model
{
    use HasFactory;

    protected $fillable = [
        'test_id',
        'roll_no',
        'starttime',
        'endtime',
    ];
}
