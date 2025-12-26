<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parameter extends Model
{
    use HasFactory;

    protected $fillable =
        ['test_name',
            'field1',
            'qno1',
            'field2',
            'qno2',
            'field3',
            'qno3',
            'field4',
            'qno4',
            'field5',
            'qno5',
            'duration',
            'pin',
            'tag',
        ];
}
